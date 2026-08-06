<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * RF20/RF24: trilha imutável e dedicada de todas as ações de um
 * desligamento — separada do log genérico (LogAuditoria) porque o módulo
 * exige sigilo e rastreabilidade específicos.
 */
class DesligamentoAuditLog extends Model
{
    public $timestamps = false;

    protected $table = 'desligamento_audit_log';

    protected $fillable = [
        'desligamento_id',
        'usuario_id',
        'acao',
        'detalhe',
    ];

    protected $casts = [
        'created_at' => 'datetime',
    ];

    protected static function booted(): void
    {
        static::creating(fn (self $registro) => $registro->created_at ??= now());

        // Imutável — trilha de auditoria não pode ser reescrita nem apagada.
        static::updating(fn () => false);
        static::deleting(fn () => false);
    }

    public function desligamento(): BelongsTo
    {
        return $this->belongsTo(Desligamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
