<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Objetivo específico (b): um período contínuo de uso de um equipamento por
 * um colaborador (inicio..fim). Quando o fim está nulo, o equipamento está
 * com aquela pessoa agora. Serve de base para separar desgaste natural de
 * mau uso na avaliação de devolução.
 */
class EquipamentoAtribuicao extends Model
{
    // Eloquent pluraliza em inglês ("equipamento_atribuicaos") — tabela explícita.
    protected $table = 'equipamento_atribuicoes';

    protected $fillable = [
        'equipamento_id',
        'usuario_id',
        'inicio',
        'fim',
        'registrado_por',
        'motivo',
    ];

    protected $casts = [
        'inicio' => 'datetime',
        'fim' => 'datetime',
    ];

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    public function registrador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'registrado_por');
    }

    /** Atribuição aberta = o colaborador ainda está com o equipamento. */
    public function emUso(): bool
    {
        return $this->fim === null;
    }

    /**
     * Duração em dias. Atribuição aberta conta até agora (tempo de uso
     * corrente), senão até o fim registrado.
     */
    public function duracaoEmDias(): int
    {
        // round + abs: Carbon devolve float com sinal e microssegundos de
        // diferença fariam 10 dias virarem 9 num cast direto.
        return (int) round(abs($this->inicio->diffInDays($this->fim ?? now())));
    }

    /** Quantos dias faltam/passaram em texto curto — usado direto na tela. */
    public function duracaoFormatada(): string
    {
        $dias = $this->duracaoEmDias();

        return $dias === 1 ? '1 dia' : "{$dias} dias";
    }
}
