<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Chip extends Model
{
    protected $fillable = [
        'numero',
        'operadora',
        'iccid',
        'status',
        'equipamento_id',
        'usuario_id',
        'plano',
        'valor_mensal',
        'data_ativacao',
        'contrato_inicio',
        'fidelidade_ate',
        'multa_cancelamento',
        'observacoes',
    ];

    protected $casts = [
        'data_ativacao' => 'date',
        'valor_mensal' => 'decimal:2',
        'contrato_inicio' => 'date',
        'fidelidade_ate' => 'date',
        'multa_cancelamento' => 'decimal:2',
    ];

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /**
     * Situação contratual do chip para decidir o cancelamento (objetivo
     * específico c): "com_fidelidade" enquanto fidelidade_ate está no futuro
     * (inclusive hoje, último dia do prazo); nos demais casos o chip está
     * "livre_para_cancelar". Comparação por data (sem hora) para o resultado
     * não mudar ao longo do último dia de fidelidade.
     */
    public function situacaoContrato(): string
    {
        if ($this->fidelidade_ate && $this->fidelidade_ate->copy()->endOfDay()->isFuture()) {
            return 'com_fidelidade';
        }

        return 'livre_para_cancelar';
    }

    /**
     * Multa que seria cobrada hoje: o valor cadastrado só vale enquanto a
     * fidelidade estiver vigente; depois disso não há multa a pagar.
     */
    public function multaAtual(): float
    {
        if ($this->situacaoContrato() !== 'com_fidelidade') {
            return 0.0;
        }

        return (float) ($this->multa_cancelamento ?? 0);
    }
}
