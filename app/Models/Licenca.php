<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Licenca extends Model
{
    protected $table = 'licencas';

    protected $fillable = [
        'software',
        'versao',
        'tipo',
        'chave',
        'quantidade_total',
        'quantidade_em_uso',
        'fornecedor',
        'data_aquisicao',
        'validade',
        'valor',
        'observacoes',
    ];

    protected $casts = [
        'data_aquisicao' => 'date',
        'validade' => 'date',
        'valor' => 'decimal:2',
    ];

    public function getQuantidadeDisponivel(): int
    {
        return $this->quantidade_total - $this->quantidade_em_uso;
    }

    public function isExpirada(): bool
    {
        return $this->validade && $this->validade->isPast();
    }
}