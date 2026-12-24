<?php

namespace App\Models;

use App\Support\Roles;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Spatie\Permission\Traits\HasRoles;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, HasRoles, HasApiTokens;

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
        if (! $this->hasAnyRole(Roles::SENSIVEIS)) {
            return false;
        }

        // Exceção pontual (RNF03 permanece obrigatório em produção): uma
        // única conta pode pular o 2FA fora de produção, para permitir
        // testes/criação de usuários sem depender de e-mail real. Ver
        // config/auth.php "two_factor_bypass_email".
        $emailComBypass = config('auth.two_factor_bypass_email');
        if ($emailComBypass && ! app()->environment('production') && $this->email === $emailComBypass) {
            return false;
        }

        return true;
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

    /** Licenças atribuídas diretamente ao usuário (por_usuario). */
    public function licencas(): BelongsToMany
    {
        return $this->belongsToMany(Licenca::class, 'licenca_atribuicoes')
            ->withPivot('equipamento_id', 'atribuida_em', 'liberada_em')
            ->withTimestamps();
    }
}