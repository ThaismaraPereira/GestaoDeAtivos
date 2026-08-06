<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Candidatura extends Model
{
    protected $fillable = [
        'vaga_id',
        'nome',
        'email',
        'telefone',
        'curriculo_path',
        'status',
        'observacoes',
        'responsavel_id',
    ];

    public function vaga(): BelongsTo
    {
        return $this->belongsTo(Vaga::class);
    }

    public function responsavel(): BelongsTo
    {
        return $this->belongsTo(User::class, 'responsavel_id');
    }
}