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

    // A chave fica cifrada no banco (APP_KEY) e fora de toArray(), para
    // não ser copiada em texto puro no log de auditoria.
    protected $hidden = ['chave'];

    protected $casts = [
        'chave' => 'encrypted',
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