<?php

namespace App\Services;

use App\Models\Chip;
use App\Models\Desligamento;
use App\Models\DesligamentoAuditLog;
use App\Models\Equipamento;
use App\Models\User;
use App\Services\LicencaAtribuicaoService;
use App\Support\Roles;

/**
 * Centraliza o módulo de Desligamento Seguro (RF21-RF23): abre o processo
 * já com sigilo automático, calcula o roteamento por conflito de
 * interesse e centraliza as transições de status — sempre gravando na
 * trilha imutável dedicada (desligamento_audit_log), separada do log
 * genérico do sistema. Mantém os componentes Livewire finos (Clean
 * Architecture: regra de negócio fora da camada de apresentação).
 */
class DesligamentoFlowService
{
    /** RF21: gestor abre o processo — sigilo e designados são calculados automaticamente pelo sistema. */
    public static function abrirProcesso(User $colaborador, User $gestor, string $motivo, ?string $motivoDetalhe, string $dataDesligamento): Desligamento
    {
        $designados = self::determinarDesignados($colaborador);

        $desligamento = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'rh_designado_id' => $designados['rh_designado_id'],
            'ti_designado_id' => $designados['ti_designado_id'],
            'motivo' => $motivo,
            'motivo_detalhe' => $motivoDetalhe,
            'data_desligamento' => $dataDesligamento,
            'status' => 'pendente',
            'sigilo' => true,
        ]);

        self::registrar($desligamento, $gestor, 'abertura', 'Processo iniciado — sigilo configurado automaticamente pelo sistema.');

        return $desligamento;
    }

    /**
     * RF22/RF23: se o colaborador pertence ao time de TI ou de RH, o
     * perfil normalmente responsável tem conflito de interesse e é
     * substituído pelo designado alternativo (backup de TI, ou o outro
     * perfil de RH).
     */
    private static function determinarDesignados(User $colaborador): array
    {
        $tiDesignado = null;
        if ($colaborador->hasRole(Roles::ADMIN_TI)) {
            $tiDesignado = User::role(Roles::ADMIN_TI_BACKUP)->where('id', '!=', $colaborador->id)->first();
        } elseif ($colaborador->hasRole(Roles::ADMIN_TI_BACKUP)) {
            $tiDesignado = User::role(Roles::ADMIN_TI)->where('id', '!=', $colaborador->id)->first();
        }

        $rhDesignado = null;
        if ($colaborador->hasRole(Roles::RH_PRINCIPAL)) {
            $rhDesignado = User::role(Roles::RH_SECUNDARIO)->where('id', '!=', $colaborador->id)->first();
        } elseif ($colaborador->hasRole(Roles::RH_SECUNDARIO)) {
            $rhDesignado = User::role(Roles::RH_PRINCIPAL)->where('id', '!=', $colaborador->id)->first();
        }

        return [
            'ti_designado_id' => $tiDesignado?->id,
            'rh_designado_id' => $rhDesignado?->id,
        ];
    }

    /** Aprovador designado (RH ou, em conflito, o substituto/Autoridade) decide a favor. */
    public static function aprovar(Desligamento $desligamento, User $aprovador, string $justificativa): void
    {
        $desligamento->update(['status' => 'aprovado']);
        self::registrar($desligamento, $aprovador, 'aprovar', $justificativa);
    }

    public static function cancelar(Desligamento $desligamento, User $ator, string $justificativa): void
    {
        $desligamento->update(['status' => 'cancelado']);
        self::registrar($desligamento, $ator, 'cancelar', $justificativa);
    }

    /** RF22: TI (ou o backup designado em caso de conflito) executa a revogação agora, sem esperar agendamento. */
    public static function executar(Desligamento $desligamento, User $ator): void
    {
        self::realizarExecucao($desligamento, $ator, 'executar');
    }

    /**
     * RF24: TI agenda a revogação para uma data/hora futura, de forma
     * confidencial — o colaborador não é notificado. A execução de fato
     * acontece via executarAgendamentosVencidos(), disparado pelo
     * scheduler (routes/console.php).
     */
    public static function agendarRevogacao(Desligamento $desligamento, User $ti, string $dataHora): void
    {
        $desligamento->update(['acesso_bloqueado_em' => $dataHora]);
        self::registrar($desligamento, $ti, 'agendar_revogacao', "Revogação de acessos agendada para {$dataHora}.");
    }

    /**
     * RF24: executa automaticamente toda revogação agendada cujo horário
     * já chegou — chamado pelo comando `desligamentos:processar` (scheduler).
     */
    public static function executarAgendamentosVencidos(): int
    {
        $pendentes = Desligamento::where('status', 'aprovado')
            ->whereNotNull('acesso_bloqueado_em')
            ->where('acesso_bloqueado_em', '<=', now())
            ->get();

        foreach ($pendentes as $desligamento) {
            self::realizarExecucao($desligamento, null, 'executar_automatico');
        }

        return $pendentes->count();
    }

    /**
     * RF22/RF24/RF25: núcleo único de execução — bloqueia o acesso do
     * colaborador, envia os equipamentos para avaliação de devolução
     * ('aguardando_avaliacao', sem usuário) e desvincula os chips, seja a
     * execução manual (RF22) ou automática via agendamento (RF24). Evita
     * duplicar essa lógica sensível em dois lugares (DRY).
     *
     * Objetivo específico (b): não devolve direto ao estoque — o TI precisa
     * avaliar se o dano é desgaste natural ou mau uso antes de liberar.
     */
    private static function realizarExecucao(Desligamento $desligamento, ?User $ator, string $acaoLog): void
    {
        $desligamento->update(['status' => 'executado', 'acesso_bloqueado_em' => now()]);

        // Elevação de privilégio: garante que o colaborador desligado não acesse mais o sistema.
        AuditLogService::atualizar($desligamento->colaborador, ['ativo' => false], 'desativar_conta');

        // RF25: equipamentos em uso do colaborador saem do estoque para avaliação.
        // O observer de Equipamento fecha a atribuição aberta ao zerar usuario_id.
        $equipamentos = Equipamento::where('usuario_id', $desligamento->colaborador_id)
            ->where('status', 'em_uso')
            ->get();
        foreach ($equipamentos as $equipamento) {
            AuditLogService::atualizar($equipamento, ['status' => 'aguardando_avaliacao', 'usuario_id' => null], 'devolucao_por_desligamento');
        }

        // RF25: chips vinculados ao colaborador são desvinculados.
        $chips = Chip::where('usuario_id', $desligamento->colaborador_id)->get();
        foreach ($chips as $chip) {
            AuditLogService::atualizar($chip, ['status' => 'inativo', 'usuario_id' => null, 'equipamento_id' => null], 'desvinculacao_por_desligamento');
        }

        // Licenças atribuídas ao colaborador são liberadas.
        $licencasLiberadas = LicencaAtribuicaoService::liberarPorUsuario($desligamento->colaborador_id);

        self::registrar($desligamento, $ator, $acaoLog, sprintf(
            'Acessos revogados; %d equipamento(s) enviado(s) para avaliação; %d chip(s) desvinculado(s); %d licença(s) liberada(s).',
            $equipamentos->count(),
            $chips->count(),
            $licencasLiberadas,
        ));
    }

    private static function registrar(Desligamento $desligamento, ?User $usuario, string $acao, ?string $detalhe = null): void
    {
        DesligamentoAuditLog::create([
            'desligamento_id' => $desligamento->id,
            'usuario_id' => $usuario?->id,
            'acao' => $acao,
            'detalhe' => $detalhe,
        ]);
    }
}
