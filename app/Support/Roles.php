<?php

namespace App\Support;

/**
 * Nomes dos 8 perfis de RBAC do sistema, centralizados para evitar strings
 * mágicas espalhadas em Policies, Livewire e Blade — um typo em um nome de
 * perfil falha silenciosamente (Gate::denies em vez de erro), então manter
 * uma única fonte de verdade reduz risco de falha de autorização (STRIDE:
 * Elevação de Privilégio) e de RBAC quebrado por divergência de string.
 */
final class Roles
{
    public const ADMIN_TI = 'Admin TI';
    public const ADMIN_TI_BACKUP = 'Admin TI Backup';
    public const GESTOR = 'Gestor';
    public const APROVADOR = 'Aprovador';
    public const RH_PRINCIPAL = 'RH Principal';
    public const RH_SECUNDARIO = 'RH Secundário';
    public const AUTORIDADE = 'Autoridade';
    public const COLABORADOR = 'Colaborador';

    public const TODOS = [
        self::ADMIN_TI,
        self::ADMIN_TI_BACKUP,
        self::GESTOR,
        self::APROVADOR,
        self::RH_PRINCIPAL,
        self::RH_SECUNDARIO,
        self::AUTORIDADE,
        self::COLABORADOR,
    ];

    /** Perfis que exigem 2FA por e-mail no login (ver App\Models\User::precisaDeSegundoFator). */
    public const SENSIVEIS = [
        self::ADMIN_TI,
        self::ADMIN_TI_BACKUP,
        self::AUTORIDADE,
        self::RH_PRINCIPAL,
    ];

    /** Perfis com algum nível de acesso ao módulo de Vagas. */
    public const MODULO_VAGAS = [
        self::GESTOR,
        self::APROVADOR,
        self::RH_PRINCIPAL,
        self::RH_SECUNDARIO,
        self::AUTORIDADE,
        self::ADMIN_TI,
    ];
}
