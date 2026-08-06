<?php

namespace App\Services;

use App\Models\Equipamento;
use App\Models\EquipamentoManutencao;
use App\Models\User;

/**
 * RF01: centraliza o registro de manutenções e avaliações de dano de um
 * equipamento, mantendo o histórico (imutável) sincronizado com o status
 * operacional do equipamento — evita que o componente Livewire decida
 * regra de negócio (Clean Architecture).
 */
class EquipamentoManutencaoService
{
    private const TIPOS_QUE_ENVIAM_PARA_MANUTENCAO = ['manutencao_preventiva', 'manutencao_corretiva'];

    public static function registrar(
        Equipamento $equipamento,
        User $adminTi,
        string $tipo,
        string $descricao,
        ?string $gravidadeDano,
        ?float $custo,
        string $dataOcorrencia,
    ): EquipamentoManutencao {
        $registro = EquipamentoManutencao::create([
            'equipamento_id' => $equipamento->id,
            'registrado_por' => $adminTi->id,
            'tipo' => $tipo,
            'descricao' => $descricao,
            'gravidade_dano' => $gravidadeDano,
            'custo' => $custo,
            'data_ocorrencia' => $dataOcorrencia,
        ]);

        if (in_array($tipo, self::TIPOS_QUE_ENVIAM_PARA_MANUTENCAO, true) && $equipamento->status !== 'manutencao') {
            AuditLogService::atualizar($equipamento, ['status' => 'manutencao'], 'enviar_para_manutencao');
        }

        return $registro;
    }

    /** Encerra a manutenção em andamento — volta o equipamento pro status anterior (em uso ou disponível). */
    public static function concluir(Equipamento $equipamento, User $adminTi, string $descricao): void
    {
        $novoStatus = $equipamento->usuario_id ? 'em_uso' : 'disponivel';

        AuditLogService::atualizar($equipamento, ['status' => $novoStatus], 'concluir_manutencao');

        EquipamentoManutencao::create([
            'equipamento_id' => $equipamento->id,
            'registrado_por' => $adminTi->id,
            'tipo' => 'manutencao_concluida',
            'descricao' => $descricao,
            'data_ocorrencia' => now()->toDateString(),
        ]);
    }
}
