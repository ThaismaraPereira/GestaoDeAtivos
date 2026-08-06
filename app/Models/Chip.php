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
        'observacoes',
    ];

    protected $casts = [
        'data_ativacao' => 'date',
        'valor_mensal' => 'decimal:2',
    ];

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}