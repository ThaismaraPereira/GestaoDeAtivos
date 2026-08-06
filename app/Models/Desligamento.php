<?php

namespace App\Models;

use App\Support\Roles;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desligamento extends Model
{
    protected $fillable = [
        'colaborador_id',
        'gestor_solicitante_id',
        'rh_designado_id',
        'ti_designado_id',
        'motivo',
        'motivo_detalhe',
        'data_desligamento',
        'acesso_bloqueado_em',
        'status',
        'sigilo',
    ];

    protected $casts = [
        'data_desligamento' => 'date',
        'acesso_bloqueado_em' => 'datetime',
        'sigilo' => 'boolean',
    ];

    /** Status em que o Admin TI (ou o backup designado) já pode agir na revogação. */
    private const STATUS_VISIVEIS_TI = ['aprovado', 'executado'];

    public function colaborador(): BelongsTo
    {
        return $this->belongsTo(User::class, 'colaborador_id');
    }

    public function gestorSolicitante(): BelongsTo
    {
        return $this->belongsTo(User::class, 'gestor_solicitante_id');
    }

    /** RF23: RH que assume quando há conflito de interesse (colaborador é do RH). */
    public function rhDesignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'rh_designado_id');
    }

    /** RF22: Admin TI que assume quando há conflito de interesse (colaborador é do TI). */
    public function tiDesignado(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ti_designado_id');
    }

    public function auditLog(): HasMany
    {
        return $this->hasMany(DesligamentoAuditLog::class)->latest('created_at');
    }

    /**
     * RF21: motivo é sigiloso — só quem tem acesso pleno ao processo (nunca
     * o próprio colaborador). Usado tanto na listagem quanto na tela de
     * detalhes, pra não duplicar a regra em dois componentes (DRY).
     */
    public function motivoVisivelPara(User $user): bool
    {
        if ($user->id === $this->colaborador_id) {
            return false;
        }

        if ($user->hasRole(Roles::AUTORIDADE)) {
            return true;
        }

        if ($user->hasRole(Roles::GESTOR)) {
            return $this->gestor_solicitante_id === $user->id;
        }

        if ($user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO])) {
            return $this->rh_designado_id === null
                ? $user->hasRole(Roles::RH_PRINCIPAL)
                : $this->rh_designado_id === $user->id;
        }

        return false;
    }

    /**
     * RF21/RF22/RF23: restringe a listagem ao que cada perfil pode
     * enxergar — espelha DesligamentoPolicy::view() em forma de consulta
     * (Eloquent não permite reaproveitar a policy numa listagem paginada).
     * Qualquer mudança de regra de sigilo precisa ser replicada nos dois
     * lugares.
     */
    public function scopeVisivelPara(Builder $query, User $user): Builder
    {
        if ($user->hasRole(Roles::AUTORIDADE)) {
            return $query->where('colaborador_id', '!=', $user->id);
        }

        if ($user->hasRole(Roles::GESTOR)) {
            return $query->where('gestor_solicitante_id', $user->id)
                ->where('colaborador_id', '!=', $user->id);
        }

        if ($user->hasRole(Roles::RH_PRINCIPAL)) {
            return $query->where('colaborador_id', '!=', $user->id)
                ->where(fn ($q) => $q->whereNull('rh_designado_id')->orWhere('rh_designado_id', $user->id));
        }

        if ($user->hasRole(Roles::RH_SECUNDARIO)) {
            return $query->where('rh_designado_id', $user->id);
        }

        if ($user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP])) {
            return $query->whereIn('status', self::STATUS_VISIVEIS_TI)
                ->where(function ($q) use ($user) {
                    $q->where('ti_designado_id', $user->id);

                    if ($user->hasRole(Roles::ADMIN_TI)) {
                        $q->orWhereNull('ti_designado_id');
                    }
                });
        }

        return $query->whereRaw('1 = 0');
    }
}
