<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * RF01: registro imutável e append-only de manutenções e avaliações de
 * dano de um equipamento — histórico não pode ser reescrito, só acrescido.
 */
class EquipamentoManutencao extends Model
{
    public $timestamps = false;

    // Eloquent pluraliza em inglês por padrão e erraria pra
    // "equipamento_manutencaos" — o nome da tabela precisa ser explícito.
    protected $table = 'equipamento_manutencoes';

    protected $fillable = [
        'equipamento_id',
        'registrado_por',
        'tipo',
        'descricao',
        'gravidade_dano',
        'custo',
        'data_ocorrencia',
    ];

    protected $casts = [
        'data_ocorrencia' => 'date',
        'custo' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());

        // Imutável — histórico de manutenção/dano não pode ser reescrito nem apagado.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }
}
