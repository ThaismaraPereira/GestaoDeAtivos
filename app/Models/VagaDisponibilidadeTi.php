<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VagaDisponibilidadeTi extends Model
{
    public $timestamps = false;

    protected $table = 'vaga_disponibilidade_ti';

    protected $fillable = [
        'vaga_id',
        'admin_ti_id',
        'disponivel',
        'prazo_dias',
        'custo_estimado',
        'observacao',
    ];

    protected $casts = [
        'disponivel' => 'boolean',
        'custo_estimado' => 'decimal:2',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());

        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function vaga(): BelongsTo
    {
        return $this->belongsTo(Vaga::class);
    }

    public function adminTi(): BelongsTo
    {
        return $this->belongsTo(User::class, 'admin_ti_id');
    }
}
