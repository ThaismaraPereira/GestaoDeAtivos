<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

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

    public function atribuicoes(): HasMany
    {
        return $this->hasMany(LicencaAtribuicao::class);
    }

    /** Atribuições ativas (liberada_em nula). */
    public function atribuicoesAtivas(): HasMany
    {
        return $this->hasMany(LicencaAtribuicao::class)->whereNull('liberada_em');
    }

    /**
     * Assentos livres. quantidade_em_uso é mantida pelo LicencaAtribuicaoService
     * (incrementa ao atribuir, decrementa ao liberar), preservando o uso legado
     * informado manualmente antes das atribuições existirem.
     */
    public function getQuantidadeDisponivel(): int
    {
        return max(0, $this->quantidade_total - $this->quantidade_em_uso);
    }

    public function isExpirada(): bool
    {
        return $this->validade && $this->validade->isPast();
    }
}