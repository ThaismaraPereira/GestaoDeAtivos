<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VagaStatusSeletivo extends Model
{
    protected $table = 'vaga_status_seletivo';

    protected $fillable = [
        'nome',
        'ordem',
        'automatico',
        'ativo',
    ];

    protected $casts = [
        'automatico' => 'boolean',
        'ativo' => 'boolean',
    ];
}
