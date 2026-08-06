<?php

namespace App\Models;

use App\Support\Roles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\HasMany;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles;

    protected $fillable = [
        'name',
        'email',
        'departamento',
        'password',
        'ativo',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'ativo' => 'boolean',
        ];
    }

    public function precisaDeSegundoFator(): bool
    {
        return $this->hasAnyRole(Roles::SENSIVEIS);
    }

    public function equipamentos(): HasMany
    {
        return $this->hasMany(Equipamento::class, 'usuario_id');
    }

    public function chips(): HasMany
    {
        return $this->hasMany(Chip::class, 'usuario_id');
    }

    public function vagasCriadas(): HasMany
    {
        return $this->hasMany(Vaga::class, 'criado_por');
    }

    public function candidaturasResponsavel(): HasMany
    {
        return $this->hasMany(Candidatura::class, 'responsavel_id');
    }

    public function desligamentos(): HasMany
    {
        return $this->hasMany(Desligamento::class, 'colaborador_id');
    }

    public function logsAuditoria(): HasMany
    {
        return $this->hasMany(LogAuditoria::class, 'usuario_id');
    }

    public function dispositivosConfiaveis(): HasMany
    {
        return $this->hasMany(DispositivoConfiavel::class, 'usuario_id');
    }
}