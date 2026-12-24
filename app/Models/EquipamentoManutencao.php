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
        // Avaliação de devolução (objetivo b): separar desgaste de mau uso.
        'causa',
        'cobrar_colaborador',
        'colaborador_avaliado_id',
    ];

    protected $casts = [
        'data_ocorrencia' => 'date',
        'custo' => 'decimal:2',
        'created_at' => 'datetime',
        'cobrar_colaborador' => 'boolean',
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

    /** Colaborador avaliado na devolução (o último que usou o equipamento). */
    public function colaboradorAvaliado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'colaborador_avaliado_id');
    }
}
