<?php

namespace App\Observers;

use App\Models\Equipamento;
use App\Models\EquipamentoAtribuicao;
use App\Services\AuditLogService;

/**
 * Objetivo específico (b): mantém o histórico de uso em sincronia com
 * `equipamentos.usuario_id` num ponto único. Qualquer caminho que troque o
 * responsável — tela do equipamento, service de desligamento, seeders —
 * passa pelo model, então o observer cobre todos sem duplicar regra.
 *
 * Regra: ao mudar de responsável, fecha a atribuição aberta (fim = agora)
 * e abre uma nova se o equipamento ficou com alguém.
 *
 * As escritas passam pelo AuditLogService para a trilha de auditoria
 * enxergar quem ganhou/perdeu o equipamento e quando.
 */
class EquipamentoObserver
{
    public function created(Equipamento $equipamento): void
    {
        if ($equipamento->usuario_id) {
            $this->abrir($equipamento, 'cadastro', $equipamento->created_at ?? now());
        }
    }

    public function updated(Equipamento $equipamento): void
    {
        if (! $equipamento->wasChanged('usuario_id')) {
            return;
        }

        $this->fecharAbertas($equipamento);

        if ($equipamento->usuario_id) {
            $this->abrir($equipamento, 'troca de responsável');
        }
    }

    /**
     * A FK já é cascade, mas apagamos antes (deleting) para conseguir
     * registrar cada exclusão na auditoria — depois do DELETE a cascata já
     * teria removido as linhas e não haveria o que logar.
     */
    public function deleting(Equipamento $equipamento): void
    {
        EquipamentoAtribuicao::where('equipamento_id', $equipamento->id)->get()
            ->each(fn (EquipamentoAtribuicao $atribuicao) => AuditLogService::excluir($atribuicao));
    }

    private function fecharAbertas(Equipamento $equipamento): void
    {
        EquipamentoAtribuicao::where('equipamento_id', $equipamento->id)
            ->whereNull('fim')
            ->get()
            ->each(fn (EquipamentoAtribuicao $atribuicao) => AuditLogService::atualizar(
                $atribuicao,
                ['fim' => now()],
                'encerrar_uso',
            ));
    }

    private function abrir(Equipamento $equipamento, string $motivo, $inicio = null): void
    {
        AuditLogService::criar(EquipamentoAtribuicao::class, [
            'equipamento_id' => $equipamento->id,
            'usuario_id' => $equipamento->usuario_id,
            // registrado_por nulo quando não há sessão (seeder, comando, execução automática).
            'registrado_por' => auth()->id(),
            'inicio' => $inicio ?? now(),
            'motivo' => $motivo,
        ], 'iniciar_uso');
    }
}
