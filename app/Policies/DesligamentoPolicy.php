<?php

namespace App\Policies;

use App\Models\Desligamento;
use App\Models\User;
use App\Support\Roles;

/**
 * RF21: sigilo — o colaborador desligado nunca acessa o próprio processo.
 * RF22/RF23: quando há conflito de interesse (colaborador é do time de TI
 * ou de RH), o perfil normalmente responsável é substituído pelo
 * designado (rh_designado_id/ti_designado_id), calculado em
 * DesligamentoFlowService::determinarDesignados().
 */
class DesligamentoPolicy
{
    /** Status em que o Admin TI (ou o backup designado) já pode agir na revogação. */
    private const STATUS_VISIVEIS_TI = ['aprovado', 'executado'];

    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole([
            Roles::AUTORIDADE, Roles::GESTOR, Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO,
            Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP,
        ]);
    }

    public function view(User $user, Desligamento $desligamento): bool
    {
        // RF21: sigilo — o colaborador nunca acessa o próprio processo.
        if ($user->id === $desligamento->colaborador_id) {
            return false;
        }

        if ($user->hasRole(Roles::AUTORIDADE)) {
            return true;
        }

        if ($user->hasRole(Roles::GESTOR)) {
            return $desligamento->gestor_solicitante_id === $user->id;
        }

        if ($user->hasRole(Roles::RH_PRINCIPAL)) {
            // RF23: se houver conflito, só o designado (RH Secundário) enxerga.
            return $desligamento->rh_designado_id === null || $desligamento->rh_designado_id === $user->id;
        }

        if ($user->hasRole(Roles::RH_SECUNDARIO)) {
            return $desligamento->rh_designado_id === $user->id;
        }

        if ($user->hasAnyRole([Roles::ADMIN_TI, Roles::ADMIN_TI_BACKUP])) {
            $autorizado = $desligamento->ti_designado_id === $user->id
                || ($desligamento->ti_designado_id === null && $user->hasRole(Roles::ADMIN_TI));

            return $autorizado && in_array($desligamento->status, self::STATUS_VISIVEIS_TI, true);
        }

        return false;
    }

    /** Gestor de Área abre o processo (caso de uso "Solicitar Desligamento"). */
    public function create(User $user): bool
    {
        return $user->hasAnyRole([Roles::GESTOR, Roles::RH_PRINCIPAL, Roles::AUTORIDADE]);
    }

    /** Aprovador designado (RH ou, em conflito, o substituto) decide — ou Autoridade, sempre. */
    public function aprovar(User $user, Desligamento $desligamento): bool
    {
        return $desligamento->status === 'pendente' && $this->ehAprovadorDesignado($user, $desligamento);
    }

    public function cancelar(User $user, Desligamento $desligamento): bool
    {
        if (in_array($desligamento->status, ['cancelado', 'executado'], true)) {
            return false;
        }

        return $this->ehAprovadorDesignado($user, $desligamento);
    }

    /** RF22: TI (ou o backup designado em caso de conflito) executa a revogação de acessos. */
    public function executar(User $user, Desligamento $desligamento): bool
    {
        if ($desligamento->status !== 'aprovado') {
            return false;
        }

        if ($desligamento->ti_designado_id) {
            return $user->id === $desligamento->ti_designado_id;
        }

        return $user->hasRole(Roles::ADMIN_TI);
    }

    /** RF24: mesmo responsável de executar() pode agendar a revogação pra uma data/hora futura. */
    public function agendarRevogacao(User $user, Desligamento $desligamento): bool
    {
        return $this->executar($user, $desligamento);
    }

    private function ehAprovadorDesignado(User $user, Desligamento $desligamento): bool
    {
        if ($user->hasRole(Roles::AUTORIDADE)) {
            return true;
        }

        if ($desligamento->rh_designado_id) {
            return $user->id === $desligamento->rh_designado_id;
        }

        return $user->hasRole(Roles::RH_PRINCIPAL);
    }
}
