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

    /** Objetivo específico (b): estado da devolução -> status do equipamento. */
    private const STATUS_APOS_AVALIACAO = [
        'sem_dano' => 'disponivel',
        'dano_leve' => 'disponivel',
        'dano_moderado' => 'manutencao',
        'dano_grave' => 'manutencao',
    ];

    /** Estado da devolução -> gravidade já usada no histórico/badges existentes. */
    private const GRAVIDADE_DA_AVALIACAO = [
        'sem_dano' => null,
        'dano_leve' => 'leve',
        'dano_moderado' => 'moderado',
        'dano_grave' => 'grave',
    ];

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

    /**
     * Objetivo específico (b): avaliação de devolução no desligamento.
     * Registra o dano observado (com causa provável) e move o equipamento:
     * sem dano/leve volta ao estoque; moderado/grave vai para manutenção.
     * "cobrar do colaborador" só é aceito quando a causa é mau uso — é o
     * que separa mau uso de desgaste natural na proposta.
     */
    public static function avaliarDevolucao(
        Equipamento $equipamento,
        User $adminTi,
        string $estado,
        string $descricao,
        string $causa,
        ?float $custo,
        bool $cobrarColaborador,
        ?User $colaboradorAvaliado,
    ): EquipamentoManutencao {
        $cobrarColaborador = $cobrarColaborador && $causa === 'mau_uso';

        $registro = EquipamentoManutencao::create([
            'equipamento_id' => $equipamento->id,
            'registrado_por' => $adminTi->id,
            'tipo' => 'avaliacao_devolucao',
            'descricao' => $descricao,
            'gravidade_dano' => self::GRAVIDADE_DA_AVALIACAO[$estado] ?? null,
            'causa' => $causa,
            'cobrar_colaborador' => $cobrarColaborador,
            'colaborador_avaliado_id' => $colaboradorAvaliado?->id,
            'custo' => $custo,
            'data_ocorrencia' => now()->toDateString(),
        ]);

        $novoStatus = self::STATUS_APOS_AVALIACAO[$estado] ?? 'disponivel';

        if ($equipamento->status !== $novoStatus) {
            AuditLogService::atualizar($equipamento, ['status' => $novoStatus], 'avaliar_devolucao');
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
