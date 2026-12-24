<?php

namespace App\Services;

use App\Models\Licenca;
use App\Models\LicencaAtribuicao;
use App\Services\AuditLogService;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

/**
 * Centraliza a regra de negócio de vinculação de licenças a equipamentos
 * ou usuários, controlando o consumo de assentos e bloqueando atribuições
 * quando a licença está vencida ou sem vagas disponíveis.
 */
class LicencaAtribuicaoService
{
    /**
     * Atribui a licença a um equipamento ou usuário.
     *
     * @throws ValidationException
     */
    public static function atribuir(Licenca $licenca, ?int $equipamentoId, ?int $usuarioId): LicencaAtribuicao
    {
        if (! $equipamentoId && ! $usuarioId) {
            throw ValidationException::withMessages([
                'alvo' => 'Selecione um equipamento ou um usuário para atribuir.',
            ]);
        }

        if ($licenca->isExpirada()) {
            throw ValidationException::withMessages([
                'licenca' => 'Não é possível atribuir uma licença vencida.',
            ]);
        }

        // Transação + lock na linha da licença: duas atribuições simultâneas não estouram os assentos.
        return DB::transaction(function () use ($licenca, $equipamentoId, $usuarioId) {
            $licenca = Licenca::whereKey($licenca->id)->lockForUpdate()->firstOrFail();

            if ($licenca->quantidade_em_uso >= $licenca->quantidade_total) {
                throw ValidationException::withMessages([
                    'licenca' => 'Sem assentos disponíveis. A licença já atingiu a quantidade máxima de uso.',
                ]);
            }

            $duplicada = $licenca->atribuicoesAtivas()
                ->when($equipamentoId, fn ($q) => $q->where('equipamento_id', $equipamentoId))
                ->when(! $equipamentoId, fn ($q) => $q->whereNull('equipamento_id'))
                ->when($usuarioId, fn ($q) => $q->where('usuario_id', $usuarioId))
                ->when(! $usuarioId, fn ($q) => $q->whereNull('usuario_id'))
                ->exists();

            if ($duplicada) {
                throw ValidationException::withMessages([
                    'alvo' => 'Esta licença já está atribuída a este destino.',
                ]);
            }

            $atribuicao = LicencaAtribuicao::create([
                'licenca_id'     => $licenca->id,
                'equipamento_id' => $equipamentoId,
                'usuario_id'     => $usuarioId,
                'atribuida_em'   => now(),
            ]);

            AuditLogService::atualizar($licenca, [
                'quantidade_em_uso' => $licenca->quantidade_em_uso + 1,
            ], 'atribuir_licenca');

            return $atribuicao;
        });
    }

    /** Libera a atribuição, devolvendo o assento. */
    public static function liberar(LicencaAtribuicao $atribuicao): void
    {
        if (! $atribuicao->ativa()) {
            return;
        }

        DB::transaction(function () use ($atribuicao) {
            $licenca = Licenca::whereKey($atribuicao->licenca_id)->lockForUpdate()->firstOrFail();

            $atribuicao->update(['liberada_em' => now()]);

            AuditLogService::atualizar($licenca, [
                'quantidade_em_uso' => max(0, $licenca->quantidade_em_uso - 1),
            ], 'liberar_licenca');
        });
    }

    /** Libera todas as atribuições ativas de uma licença para um usuário (usado no desligamento). */
    public static function liberarPorUsuario(int $usuarioId): int
    {
        $liberadas = 0;

        foreach (LicencaAtribuicao::where('usuario_id', $usuarioId)
            ->whereNull('liberada_em')
            ->get() as $atribuicao) {
            self::liberar($atribuicao);
            $liberadas++;
        }

        return $liberadas;
    }
}
