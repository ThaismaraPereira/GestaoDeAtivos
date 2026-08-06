<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Vaga extends Model
{
    protected $fillable = [
        'titulo',
        'departamento',
        'descricao',
        'requisitos',
        'salario_min',
        'salario_max',
        'tipo_contrato',
        'modalidade',
        'equipamentos_solicitados',
        'acessos_solicitados',
        'candidatura_aprovada_id',
        'previsao_inicio',
        'status',
        'criado_por',
        'aprovado_por',
        'data_abertura',
        'data_encerramento',
    ];

    protected $casts = [
        'data_abertura' => 'date',
        'data_encerramento' => 'date',
        'previsao_inicio' => 'date',
        'salario_min' => 'decimal:2',
        'salario_max' => 'decimal:2',
        'equipamentos_solicitados' => 'array',
    ];

    public function criador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'criado_por');
    }

    public function aprovador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprovado_por');
    }

    public function candidaturas(): HasMany
    {
        return $this->hasMany(Candidatura::class);
    }

    public function candidaturaAprovada(): BelongsTo
    {
        return $this->belongsTo(Candidatura::class, 'candidatura_aprovada_id');
    }

    public function aprovacoes(): HasMany
    {
        return $this->hasMany(VagaAprovacao::class)->latest('created_at');
    }

    public function movimentacoes(): HasMany
    {
        return $this->hasMany(VagaMovimentacao::class)->latest('created_at');
    }

    public function disponibilidadesTi(): HasMany
    {
        return $this->hasMany(VagaDisponibilidadeTi::class)->latest('created_at');
    }

    /** Última verificação de disponibilidade do TI registrada para esta vaga. */
    public function ultimaDisponibilidadeTi(): ?VagaDisponibilidadeTi
    {
        return $this->disponibilidadesTi()->first();
    }

    /** RF18: última movimentação registrada — é nela que o RF18 (gerenciar envolvidos) atua. */
    public function ultimaMovimentacao(): ?VagaMovimentacao
    {
        return $this->movimentacoes()->first();
    }
}