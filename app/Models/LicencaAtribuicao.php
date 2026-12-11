<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Pivô que registra a vinculação de uma licença a um equipamento ou a
 * um usuário (um dos dois é obrigatório). O modelo rastreia quando a
 * atribuição foi feita e, quando liberada, quando isso aconteceu.
 */
class LicencaAtribuicao extends Model
{
    protected $table = 'licenca_atribuicoes';

    protected $fillable = [
        'licenca_id',
        'equipamento_id',
        'usuario_id',
        'atribuida_em',
        'liberada_em',
    ];

    protected $casts = [
        'atribuida_em' => 'datetime',
        'liberada_em'  => 'datetime',
    ];

    public function licenca(): BelongsTo
    {
        return $this->belongsTo(Licenca::class);
    }

    public function equipamento(): BelongsTo
    {
        return $this->belongsTo(Equipamento::class);
    }

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /** Atribuição ainda em vigor. */
    public function ativa(): bool
    {
        return $this->liberada_em === null;
    }
}
