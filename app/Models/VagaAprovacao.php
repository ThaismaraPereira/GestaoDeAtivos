<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class VagaAprovacao extends Model
{
    public $timestamps = false;

    // Eloquent pluraliza em inglês por padrão e erraria pra
    // "vaga_aprovacaos" — o nome da tabela precisa ser explícito.
    protected $table = 'vaga_aprovacoes';

    protected $fillable = [
        'vaga_id',
        'aprovador_id',
        'tipo',
        'decisao',
        'adendo',
        'justificativa',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());

        // Imutável: nenhuma decisão de aprovação pode ser alterada ou
        // apagada depois de registrada (RF20 — trilha de auditoria).
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function vaga(): BelongsTo
    {
        return $this->belongsTo(Vaga::class);
    }

    public function aprovador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'aprovador_id');
    }
}
