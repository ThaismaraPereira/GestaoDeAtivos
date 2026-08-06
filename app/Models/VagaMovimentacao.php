<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VagaMovimentacao extends Model
{
    public $timestamps = false;

    // Eloquent pluraliza em inglês por padrão e erraria pra
    // "vaga_movimentacaos" — o nome da tabela precisa ser explícito.
    protected $table = 'vaga_movimentacoes';

    protected $fillable = [
        'vaga_id',
        'usuario_id',
        'tipo',
        'descricao',
        'status_anterior',
        'status_novo',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());

        // Imutável — histórico de movimentação não pode ser reescrito.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function vaga(): BelongsTo
    {
        return $this->belongsTo(Vaga::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /** RF18: destinatários das notificações desta movimentação. */
    public function envolvidos(): HasMany
    {
        return $this->hasMany(VagaNotificacaoEnvolvido::class, 'movimentacao_id');
    }
}
