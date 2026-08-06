<?php

namespace App\Services;

use App\Models\Candidatura;
use App\Models\User;
use App\Models\Vaga;
use App\Models\VagaAprovacao;
use App\Models\VagaDisponibilidadeTi;
use App\Models\VagaMovimentacao;
use App\Models\VagaNotificacaoEnvolvido;
use App\Support\Roles;

/**
 * Centraliza a máquina de status do módulo de Vagas (RF05-RF12): toda
 * transição de status passa por aqui, sempre gravando a decisão formal
 * (vaga_aprovacoes / vaga_disponibilidade_ti quando aplicável) e o
 * histórico de movimentação (vaga_movimentacoes). Mantém os componentes
 * Livewire finos — eles só autorizam e chamam o serviço (Clean
 * Architecture: regra de negócio fora da camada de apresentação).
 */
class VagaFlowService
{
    /** RF05: gestor formaliza o pedido e encaminha para o(s) aprovador(es). */
    public static function enviarParaAprovacao(Vaga $vaga, User $gestor): void
    {
        self::mudarStatus($vaga, 'aguardando_aprovacao', $gestor, 'status_manual', 'Vaga enviada para aprovação.');
    }

    public static function aprovar(Vaga $vaga, User $aprovador): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $aprovador->id,
            'tipo' => 'aprovacao_vaga',
            'decisao' => 'aprovado',
        ]);

        self::mudarStatus($vaga, 'aguardando_ti', $aprovador, 'aprovacao', 'Vaga aprovada, encaminhada ao TI.');
    }

    public static function aprovarComAdendo(Vaga $vaga, User $aprovador, string $adendo): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $aprovador->id,
            'tipo' => 'aprovacao_vaga',
            'decisao' => 'aprovado_com_adendo',
            'adendo' => $adendo,
        ]);

        self::mudarStatus($vaga, 'aprovada_com_adendo', $aprovador, 'aprovacao', "Aprovada com adendo: {$adendo}");
    }

    public static function reprovar(Vaga $vaga, User $aprovador, string $justificativa): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $aprovador->id,
            'tipo' => 'aprovacao_vaga',
            'decisao' => 'reprovado',
            'justificativa' => $justificativa,
        ]);

        self::mudarStatus($vaga, 'reprovada', $aprovador, 'aprovacao', $justificativa);
    }

    /** RF06: gestor reconhece o adendo e a vaga segue pro TI. */
    public static function reconhecerAdendo(Vaga $vaga, User $gestor): void
    {
        self::mudarStatus($vaga, 'aguardando_ti', $gestor, 'status_manual', 'Gestor reconheceu o adendo da aprovação.');
    }

    /** RF07: Autoridade encerra/veta a vaga em qualquer etapa não finalizada. */
    public static function vetar(Vaga $vaga, User $autoridade, string $justificativa): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $autoridade->id,
            'tipo' => 'encerramento_autoridade',
            'decisao' => 'encerrado',
            'justificativa' => $justificativa,
        ]);

        self::mudarStatus($vaga, 'encerrada_autoridade', $autoridade, 'aprovacao', $justificativa);
    }

    /** RF08: TI confirma que equipamentos e acessos estão disponíveis de imediato. */
    public static function confirmarDisponivel(Vaga $vaga, User $adminTi, ?string $observacao = null): void
    {
        VagaDisponibilidadeTi::create([
            'vaga_id' => $vaga->id,
            'admin_ti_id' => $adminTi->id,
            'disponivel' => true,
            'observacao' => $observacao,
        ]);

        self::mudarStatus($vaga, 'em_divulgacao', $adminTi, 'ti_feedback', 'TI confirmou disponibilidade de equipamentos e acessos.');
    }

    /** RF09: TI indica indisponibilidade só com prazo (sem custo adicional). */
    public static function informarIndisponivelSoPrazo(Vaga $vaga, User $adminTi, int $prazoDias, ?string $observacao = null): void
    {
        VagaDisponibilidadeTi::create([
            'vaga_id' => $vaga->id,
            'admin_ti_id' => $adminTi->id,
            'disponivel' => false,
            'prazo_dias' => $prazoDias,
            'observacao' => $observacao,
        ]);

        self::mudarStatus($vaga, 'aguardando_recursos', $adminTi, 'ti_feedback', "TI informou prazo de {$prazoDias} dia(s) para disponibilizar os recursos.");
    }

    /** RF09: TI indica indisponibilidade com custo estimado + prazo, vai para aprovação de custo. */
    public static function informarIndisponivelCustoPrazo(Vaga $vaga, User $adminTi, int $prazoDias, float $custoEstimado, ?string $observacao = null): void
    {
        VagaDisponibilidadeTi::create([
            'vaga_id' => $vaga->id,
            'admin_ti_id' => $adminTi->id,
            'disponivel' => false,
            'prazo_dias' => $prazoDias,
            'custo_estimado' => $custoEstimado,
            'observacao' => $observacao,
        ]);

        self::mudarStatus($vaga, 'aguardando_custo', $adminTi, 'ti_feedback', "TI informou custo estimado de R$ {$custoEstimado} e prazo de {$prazoDias} dia(s).");
    }

    /** RF10: aprovador decide pela aquisição — segue prazo se houver, senão vai direto pra divulgação. */
    public static function aprovarCusto(Vaga $vaga, User $aprovador): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $aprovador->id,
            'tipo' => 'aprovacao_custo',
            'decisao' => 'aprovado',
        ]);

        $disponibilidade = $vaga->ultimaDisponibilidadeTi();
        $novoStatus = ($disponibilidade?->prazo_dias ?? 0) > 0 ? 'aguardando_recursos' : 'em_divulgacao';

        self::mudarStatus($vaga, $novoStatus, $aprovador, 'aprovacao', 'Custo de aquisição aprovado.');
    }

    /** RF10: aprovador reprova o custo — vaga é suspensa/cancelada. */
    public static function reprovarCusto(Vaga $vaga, User $aprovador, string $justificativa): void
    {
        VagaAprovacao::create([
            'vaga_id' => $vaga->id,
            'aprovador_id' => $aprovador->id,
            'tipo' => 'aprovacao_custo',
            'decisao' => 'reprovado',
            'justificativa' => $justificativa,
        ]);

        self::mudarStatus($vaga, 'cancelada', $aprovador, 'aprovacao', $justificativa);
    }

    /** RF13: RH registra o candidato aprovado — a vaga passa a apontar pra candidatura vencedora. */
    public static function registrarCandidatoAprovado(Vaga $vaga, User $rh, Candidatura $candidatura): void
    {
        $anterior = $vaga->getOriginal('status');

        AuditLogService::atualizar($vaga, [
            'status' => 'aguardando_documentacao',
            'candidatura_aprovada_id' => $candidatura->id,
        ], 'vaga_aguardando_documentacao');

        self::criarMovimentacao($vaga, $rh, 'status_manual', "Candidato aprovado registrado: {$candidatura->nome}.", $anterior, 'aguardando_documentacao');
    }

    /** RF14: RH confirma que recebeu a documentação do candidato aprovado. */
    public static function confirmarDocumentacao(Vaga $vaga, User $rh): void
    {
        self::mudarStatus($vaga, 'agendando_exame', $rh, 'status_manual', 'Documentação confirmada pelo RH.');
    }

    /** RF15: RH confirma o agendamento do exame admissional e registra a previsão de início. */
    public static function registrarExameEPrevisao(Vaga $vaga, User $rh, string $previsaoInicio): void
    {
        $anterior = $vaga->getOriginal('status');

        AuditLogService::atualizar($vaga, [
            'status' => 'aguardando_inicio',
            'previsao_inicio' => $previsaoInicio,
        ], 'vaga_aguardando_inicio');

        self::criarMovimentacao($vaga, $rh, 'status_manual', "Exame agendado; previsão de início registrada para {$previsaoInicio}.", $anterior, 'aguardando_inicio');
    }

    /** RF17: RH confirma o início do colaborador — vaga preenchida. */
    public static function confirmarInicio(Vaga $vaga, User $rh): void
    {
        self::mudarStatus($vaga, 'preenchida', $rh, 'status_manual', 'RH confirmou o início do colaborador.');
    }

    /** RF16: RH reagenda a data de início informando justificativa; gestor é notificado. */
    public static function reagendarInicio(Vaga $vaga, User $rh, string $novaData, string $justificativa): void
    {
        $anterior = $vaga->getOriginal('status');

        AuditLogService::atualizar($vaga, [
            'status' => 'inicio_reagendado',
            'previsao_inicio' => $novaData,
        ], 'vaga_inicio_reagendado');

        self::criarMovimentacao($vaga, $rh, 'reagendamento', "Início reagendado para {$novaData}. Motivo: {$justificativa}", $anterior, 'inicio_reagendado');
    }

    /** RF11/RF12: transição automática (chamada pelo scheduler), sem usuário associado. */
    public static function transicaoAutomatica(Vaga $vaga, string $novoStatus, string $descricao): void
    {
        $anterior = $vaga->getOriginal('status');

        AuditLogService::atualizar($vaga, ['status' => $novoStatus], "auto_{$novoStatus}");

        self::criarMovimentacao($vaga, null, 'status_auto', $descricao, $anterior, $novoStatus);
    }

    private static function mudarStatus(Vaga $vaga, string $novoStatus, User $usuario, string $tipoMovimentacao, string $descricao): void
    {
        $anterior = $vaga->status;

        AuditLogService::atualizar($vaga, ['status' => $novoStatus], "vaga_{$novoStatus}");

        self::criarMovimentacao($vaga, $usuario, $tipoMovimentacao, $descricao, $anterior, $novoStatus);
    }

    /**
     * RF20: ponto único de criação de VagaMovimentacao — garante que toda
     * movimentação, manual ou automática, também gere os destinatários
     * padrão de notificação (RF18), sem repetir esse passo em cada método
     * de transição (DRY).
     */
    private static function criarMovimentacao(Vaga $vaga, ?User $usuario, string $tipo, string $descricao, ?string $statusAnterior, string $statusNovo): VagaMovimentacao
    {
        $movimentacao = VagaMovimentacao::create([
            'vaga_id' => $vaga->id,
            'usuario_id' => $usuario?->id,
            'tipo' => $tipo,
            'descricao' => $descricao,
            'status_anterior' => $statusAnterior,
            'status_novo' => $statusNovo,
        ]);

        self::registrarEnvolvidosPadrao($movimentacao, $vaga);

        return $movimentacao;
    }

    /**
     * RF18: pré-seleciona os destinatários padrão de uma movimentação —
     * o gestor que abriu a vaga e o(s) RH — via canal "painel". O RH pode
     * ajustar essa lista depois com ajustarEnvolvidos().
     */
    private static function registrarEnvolvidosPadrao(VagaMovimentacao $movimentacao, Vaga $vaga): void
    {
        $destinatarios = User::role([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO])->pluck('id')->all();

        if ($vaga->criado_por) {
            $destinatarios[] = $vaga->criado_por;
        }

        foreach (array_unique($destinatarios) as $usuarioId) {
            VagaNotificacaoEnvolvido::create([
                'movimentacao_id' => $movimentacao->id,
                'usuario_id' => $usuarioId,
                'canal' => 'painel',
            ]);
        }
    }

    /**
     * RF18: RH ajusta manualmente quem recebe a notificação de uma
     * movimentação específica — substitui a lista de destinatários pela
     * seleção informada.
     */
    public static function ajustarEnvolvidos(VagaMovimentacao $movimentacao, array $usuarioIds, string $canal = 'painel'): void
    {
        $movimentacao->envolvidos()->delete();

        foreach (array_unique($usuarioIds) as $usuarioId) {
            VagaNotificacaoEnvolvido::create([
                'movimentacao_id' => $movimentacao->id,
                'usuario_id' => $usuarioId,
                'canal' => $canal,
            ]);
        }
    }
}
