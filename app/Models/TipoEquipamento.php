<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class TipoEquipamento extends Model
{
    protected $table = 'tipos_equipamento';

    protected $fillable = ['nome', 'descricao', 'ativo'];

    protected $casts = ['ativo' => 'boolean'];

    public function equipamentos(): HasMany
    {
        return $this->hasMany(Equipamento::class, 'tipo_id');
    }
}
