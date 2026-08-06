<?php

namespace App\Policies;

use App\Models\User;
use App\Models\Vaga;
use App\Support\Roles;

class VagaPolicy
{
    public function viewAny(User $user): bool
    {
        return $user->hasAnyRole(Roles::MODULO_VAGAS);
    }

    public function view(User $user, Vaga $vaga): bool
    {
        return $this->viewAny($user);
    }

    public function create(User $user): bool
    {
        return $user->hasRole(Roles::GESTOR);
    }

    public function update(User $user, Vaga $vaga): bool
    {
        if ($vaga->status === 'rascunho') {
            return $user->hasRole(Roles::GESTOR);
        }

        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    public function delete(User $user, Vaga $vaga): bool
    {
        return $user->hasRole(Roles::GESTOR) && $vaga->status === 'rascunho';
    }

    public function enviarParaAprovacao(User $user, Vaga $vaga): bool
    {
        return $user->hasRole(Roles::GESTOR) && $vaga->status === 'rascunho';
    }

    /** RF06: aprovar, reprovar ou aprovar com adendos — qualquer perfil Aprovador. */
    public function decidirAprovacao(User $user, Vaga $vaga): bool
    {
        return $user->hasRole(Roles::APROVADOR) && $vaga->status === 'aguardando_aprovacao';
    }

    /** RF06: só o gestor que abriu a vaga reconhece o adendo pra seguir o fluxo. */
    public function reconhecerAdendo(User $user, Vaga $vaga): bool
    {
        return $vaga->status === 'aprovada_com_adendo' && $user->id === $vaga->criado_por;
    }

    /** RF07: Autoridade pode encerrar/vetar a qualquer momento, exceto vaga já finalizada. */
    public function vetar(User $user, Vaga $vaga): bool
    {
        $finalizados = ['reprovada', 'encerrada_autoridade', 'preenchida', 'cancelada'];

        return $user->hasRole(Roles::AUTORIDADE) && ! in_array($vaga->status, $finalizados, true);
    }

    /** RF08/RF09: Admin TI confirma disponibilidade de equipamentos e acessos. */
    public function informarDisponibilidadeTi(User $user, Vaga $vaga): bool
    {
        return $user->hasRole(Roles::ADMIN_TI) && $vaga->status === 'aguardando_ti';
    }

    /** RF10: Aprovador decide sobre o custo estimado informado pelo TI. */
    public function decidirCusto(User $user, Vaga $vaga): bool
    {
        return $user->hasRole(Roles::APROVADOR) && $vaga->status === 'aguardando_custo';
    }

    private function ehRh(User $user): bool
    {
        return $user->hasAnyRole([Roles::RH_PRINCIPAL, Roles::RH_SECUNDARIO]);
    }

    /** RF13: RH registra o candidato aprovado no processo seletivo. */
    public function registrarCandidatoAprovado(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user) && $vaga->status === 'em_selecao';
    }

    /** RF14: RH confirma que a documentação do candidato foi recebida. */
    public function confirmarDocumentacao(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user) && $vaga->status === 'aguardando_documentacao';
    }

    /** RF15: RH confirma agendamento do exame admissional e registra a previsão de início. */
    public function registrarExame(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user) && $vaga->status === 'agendando_exame';
    }

    /** RF17: RH confirma o início do colaborador (ou após reagendamento). */
    public function confirmarInicio(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user) && in_array($vaga->status, ['aguardando_inicio', 'inicio_reagendado'], true);
    }

    /** RF16: RH reagenda a data de início informando justificativa. */
    public function reagendarInicio(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user) && in_array($vaga->status, ['aguardando_inicio', 'inicio_reagendado'], true);
    }

    /** RF18: RH/DP ajusta os destinatários de notificação da última movimentação da vaga. */
    public function gerenciarEnvolvidos(User $user, Vaga $vaga): bool
    {
        return $this->ehRh($user);
    }
}
