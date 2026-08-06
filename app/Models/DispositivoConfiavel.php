<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Dispositivo/navegador que já completou o desafio de 2FA e foi marcado
 * como confiável pelo próprio usuário, permitindo pular o código de
 * verificação por até 30 dias nesse mesmo navegador. O 2FA em si continua
 * obrigatório para os perfis sensíveis (RNF03) — isto é só uma forma de
 * não repeti-lo a cada login já reconhecido.
 */
class DispositivoConfiavel extends Model
{
    protected $table = 'dispositivos_confiaveis';

    protected $fillable = [
        'usuario_id',
        'token_hash',
        'user_agent',
        'ip',
        'expira_em',
        'ultimo_uso_em',
    ];

    protected function casts(): array
    {
        return [
            'expira_em' => 'datetime',
            'ultimo_uso_em' => 'datetime',
        ];
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }
}
