<?php

namespace Database\Seeders;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Database\Seeder;

/**
 * Cria os usuários iniciais do sistema. Como o cadastro público está
 * desativado (usuários só são criados por um Admin TI via /usuarios), sem
 * este seeder ninguém conseguiria logar pela primeira vez — é o "usuário
 * zero" que destrava o resto do fluxo de administração.
 *
 * Restrito a local/testing de propósito: a senha é fixa e pública
 * ("password"), então rodar isso em produção criaria uma conta Admin TI
 * com credencial conhecida — falha clássica de credencial padrão
 * (STRIDE: Spoofing / Elevação de Privilégio). Em produção, o primeiro
 * Admin TI deve ser criado manualmente com uma senha forte.
 */
class AdminTiSeeder extends Seeder
{
    public function run(): void
    {
        if (! app()->environment(['local', 'testing', 'demo']) && ! config('demo.isolado')) {
            $this->command?->warn('AdminTiSeeder ignorado: só roda em local/testing (evita credencial padrão em produção).');

            return;
        }

        $admin = User::firstOrCreate(
            ['email' => 'admin@exemplo.com.br'],
            [
                'name'              => 'Administrador TI',
                'password'          => 'password',
                'ativo'             => true,
                'email_verified_at' => now(),
            ]
        );
        $admin->assignRole(Roles::ADMIN_TI);

        // Segundo usuário sem perfil sensível, para testar o sistema sem o
        // fluxo de 2FA por e-mail (que exige envio/leitura real do código).
        $colaborador = User::firstOrCreate(
            ['email' => 'colaborador@exemplo.com.br'],
            [
                'name'              => 'Colaborador Teste',
                'password'          => 'password',
                'ativo'             => true,
                'email_verified_at' => now(),
            ]
        );
        $colaborador->assignRole(Roles::COLABORADOR);
    }
}
