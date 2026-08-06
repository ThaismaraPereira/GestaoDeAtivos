<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * RF18: quem deve ser notificado sobre uma movimentação específica da vaga.
 * Diferente de VagaMovimentacao/VagaAprovacao (histórico imutável), esta
 * lista é intencionalmente ajustável — RH pode adicionar/remover
 * destinatários e o campo `lido` muda quando o usuário abre a notificação.
 */
class VagaNotificacaoEnvolvido extends Model
{
    public $timestamps = false;

    protected $table = 'vaga_notificacoes_envolvidos';

    protected $fillable = [
        'movimentacao_id',
        'usuario_id',
        'canal',
        'lido',
    ];

    protected $casts = [
        'lido' => 'boolean',
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());
    }

    public function movimentacao(): BelongsTo
    {
        return $this->belongsTo(VagaMovimentacao::class, 'movimentacao_id');
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
