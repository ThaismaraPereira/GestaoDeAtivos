<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipamento extends Model
{
    protected $fillable = [
        'patrimonio', 'tipo_id', 'marca', 'modelo', 'numero_serie',
        'status', 'usuario_id', 'data_aquisicao', 'valor_aquisicao',
        'garantia_ate', 'observacoes',
    ];

    protected $casts = [
        'data_aquisicao'  => 'date',
        'garantia_ate'    => 'date',
        'valor_aquisicao' => 'decimal:2',
    ];

    public function tipo(): BelongsTo
    {
        return $this->belongsTo(TipoEquipamento::class, 'tipo_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function chips(): HasMany
    {
        return $this->hasMany(Chip::class);
    }

    /** RF01: histórico de manutenções e avaliação de danos, mais recente primeiro. */
    public function manutencoes(): HasMany
    {
        return $this->hasMany(EquipamentoManutencao::class)->latest('data_ocorrencia')->latest('created_at');
    }
}