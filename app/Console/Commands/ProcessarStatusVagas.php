<?php

namespace App\Console\Commands;

use App\Models\Candidatura;
use App\Models\User;
use App\Models\Vaga;
use App\Models\VagaMovimentacao;
use App\Notifications\PrevisaoInicioNotification;
use App\Services\AuditLogService;
use App\Services\VagaFlowService;
use App\Support\Roles;
use Illuminate\Console\Command;
use Illuminate\Support\Collection;

class ProcessarStatusVagas extends Command
{
    protected $signature = 'vagas:processar-status';

    protected $description = 'Executa as transições automáticas de status de vagas e candidaturas (Módulo 2)';

    private const STATUS_NAO_FINAIS_CANDIDATURA = [
        'recebida', 'triagem', 'triagem_aprovada',
        'entrevista_agendada', 'entrevista_realizada', 'teste_tecnico',
        'aguardando_resultado', 'aprovado', 'proposta_enviada',
    ];

    /** Status finais da vaga — nada mais transiciona a partir daqui (RF11/RF20). */
    private const STATUS_FINAIS_VAGA = [
        'reprovada', 'encerrada_autoridade', 'preenchida', 'cancelada',
    ];

    public function handle(): int
    {
        $total = 0;

        $total += $this->liberarRecursosComPrazoVencido();
        $total += $this->moverParaSelecaoNaPrimeiraCandidatura();
        $total += $this->encerrarVagasComDataVencida();
        $total += $this->notificarRhPrevisaoInicioHoje();
        $total += $this->encaminharCandidaturasRecebidasParaTriagem();
        $total += $this->dispararPropostaAutomatica();
        $total += $this->recusarPropostasSemResposta(7);
        $total += $this->reprovarAguardandoResultadoSemResposta(15);
        $total += $this->reprovarCandidaturasDeVagasEncerradas();
        $total += $this->cancelarRascunhosAbandonados(30);

        $this->info("Transições automáticas aplicadas: {$total}.");

        return self::SUCCESS;
    }

    /**
     * Aplica a mesma transição de status a cada registro do lote, gravando
     * o log de auditoria de cada um — evita repetir o laço "update + log"
     * em cada uma das transições automáticas (DRY).
     */
    private function aplicarTransicao(Collection $registros, array $dados, string $acao): int
    {
        foreach ($registros as $registro) {
            AuditLogService::atualizar($registro, $dados, $acao);
        }

        return $registros->count();
    }

    /**
     * RF09/RF11: Vaga em 'Aguardando Recursos' cujo prazo informado pelo TI
     * já se esgotou (created_at da última disponibilidade + prazo_dias)
     * muda automaticamente para 'Em Divulgação'.
     *
     * O cálculo do vencimento é feito em PHP (Carbon) em vez de SQL bruto
     * (DATE_ADD/INTERVAL é sintaxe exclusiva do MySQL e quebra nos testes,
     * que rodam em SQLite) — mantém a lógica portável entre drivers.
     */
    private function liberarRecursosComPrazoVencido(): int
    {
        $vagas = Vaga::where('status', 'aguardando_recursos')
            ->get()
            ->filter(function (Vaga $vaga) {
                $disponibilidade = $vaga->ultimaDisponibilidadeTi();

                return $disponibilidade
                    && $disponibilidade->prazo_dias
                    && $disponibilidade->created_at->copy()->addDays($disponibilidade->prazo_dias)->lte(now());
            });

        foreach ($vagas as $vaga) {
            VagaFlowService::transicaoAutomatica($vaga, 'em_divulgacao', 'Prazo informado pelo TI esgotado — recursos liberados.');
        }

        return $vagas->count();
    }

    /** RF11: Vaga: em_divulgacao -> em_selecao assim que recebe a primeira candidatura */
    private function moverParaSelecaoNaPrimeiraCandidatura(): int
    {
        $vagas = Vaga::where('status', 'em_divulgacao')->whereHas('candidaturas')->get();

        foreach ($vagas as $vaga) {
            VagaFlowService::transicaoAutomatica($vaga, 'em_selecao', 'Primeira candidatura recebida.');
        }

        return $vagas->count();
    }

    /** Vaga: em_divulgacao/em_selecao -> cancelada quando a data de encerramento passa */
    private function encerrarVagasComDataVencida(): int
    {
        $vagas = Vaga::whereIn('status', ['em_divulgacao', 'em_selecao'])
            ->whereNotNull('data_encerramento')
            ->whereDate('data_encerramento', '<', now())
            ->get();

        foreach ($vagas as $vaga) {
            VagaFlowService::transicaoAutomatica($vaga, 'cancelada', 'Data de encerramento da vaga atingida sem preenchimento.');
        }

        return $vagas->count();
    }

    /**
     * RF16: no dia da previsão de início, notifica o RH para confirmar o
     * início ou registrar um reagendamento com justificativa. Marca a vaga
     * com uma VagaMovimentacao do dia pra não notificar duas vezes se o
     * comando rodar mais de uma vez no mesmo dia.
     */
    private function notificarRhPrevisaoInicioHoje(): int
    {
        $vagas = Vaga::where('status', 'aguardando_inicio')
            ->whereDate('previsao_inicio', now()->toDateString())
            ->whereDoesntHave('movimentacoes', function ($q) {
                $q->where('tipo', 'notificacao_previsao_inicio')
                    ->whereDate('created_at', now()->toDateString());
            })
            ->get();

        if ($vagas->isEmpty()) {
            return 0;
        }

        $rh = User::role([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO])->get();

        foreach ($vagas as $vaga) {
            foreach ($rh as $usuario) {
                $usuario->notify(new PrevisaoInicioNotification($vaga));
            }

            VagaMovimentacao::create([
                'vaga_id' => $vaga->id,
                'usuario_id' => null,
                'tipo' => 'notificacao_previsao_inicio',
                'descricao' => 'RH notificado: hoje é o dia previsto para o início do colaborador.',
                'status_anterior' => $vaga->status,
                'status_novo' => $vaga->status,
            ]);
        }

        return $vagas->count();
    }

    /** 4. Candidatura: recebida -> triagem automaticamente, entra na fila do RH */
    private function encaminharCandidaturasRecebidasParaTriagem(): int
    {
        $candidaturas = Candidatura::where('status', 'recebida')->get();

        return $this->aplicarTransicao($candidaturas, ['status' => 'triagem'], 'auto_triagem');
    }

    /** 5. Candidatura: aprovado -> proposta_enviada, sistema dispara a proposta automaticamente */
    private function dispararPropostaAutomatica(): int
    {
        $candidaturas = Candidatura::where('status', 'aprovado')->get();

        return $this->aplicarTransicao($candidaturas, ['status' => 'proposta_enviada'], 'auto_proposta_enviada');
    }

    /** 6. Candidatura: proposta_enviada -> proposta_recusada se não houver resposta em N dias */
    private function recusarPropostasSemResposta(int $dias): int
    {
        $candidaturas = Candidatura::where('status', 'proposta_enviada')
            ->where('updated_at', '<=', now()->subDays($dias))
            ->get();

        return $this->aplicarTransicao($candidaturas, ['status' => 'proposta_recusada'], 'auto_proposta_recusada_timeout');
    }

    /** 7. Candidatura: aguardando_resultado -> reprovado se não houver retorno em N dias */
    private function reprovarAguardandoResultadoSemResposta(int $dias): int
    {
        $candidaturas = Candidatura::where('status', 'aguardando_resultado')
            ->where('updated_at', '<=', now()->subDays($dias))
            ->get();

        return $this->aplicarTransicao($candidaturas, ['status' => 'reprovado'], 'auto_reprovado_timeout');
    }

    /** 8. Candidatura: qualquer status não final -> reprovado quando a vaga é finalizada */
    private function reprovarCandidaturasDeVagasEncerradas(): int
    {
        $candidaturas = Candidatura::whereIn('status', self::STATUS_NAO_FINAIS_CANDIDATURA)
            ->whereHas('vaga', fn ($q) => $q->whereIn('status', self::STATUS_FINAIS_VAGA))
            ->get();

        return $this->aplicarTransicao($candidaturas, ['status' => 'reprovado'], 'auto_reprovado_vaga_encerrada');
    }

    /** 9. Vaga: rascunho -> cancelada se abandonada por N dias sem envio para aprovação */
    private function cancelarRascunhosAbandonados(int $dias): int
    {
        $vagas = Vaga::where('status', 'rascunho')
            ->where('created_at', '<=', now()->subDays($dias))
            ->get();

        return $this->aplicarTransicao($vagas, ['status' => 'cancelada'], 'auto_cancelar_abandonada');
    }
}
