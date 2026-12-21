<?php

namespace App\Console\Commands;

use App\Models\User;
use App\Support\Roles;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\Rules\Password;

/**
 * Primeiro acesso de uma implantação nova (banco sem dados de exemplo):
 * cria o Admin TI. A senha é digitada no terminal (oculta), nunca passada
 * como argumento, para não ficar no histórico do shell.
 */
class CriarAdmin extends Command
{
    protected $signature = 'ativos:criar-admin {email : E-mail do administrador} {nome : Nome completo} {--departamento=Tecnologia da Informação}';

    protected $description = 'Cria o primeiro usuário Admin TI de uma implantação';

    public function handle(): int
    {
        $email = mb_strtolower(trim($this->argument('email')));

        if (User::where('email', $email)->exists()) {
            $this->error("Já existe usuário com o e-mail '{$email}'.");

            return self::FAILURE;
        }

        $senha = (string) $this->secret('Senha (mín. 12 caracteres, letras, números e símbolo)');
        if ($senha !== (string) $this->secret('Repita a senha')) {
            $this->error('As senhas não conferem.');

            return self::FAILURE;
        }

        $validacao = Validator::make(
            ['email' => $email, 'password' => $senha],
            ['email' => ['required', 'email'], 'password' => ['required', Password::min(12)->letters()->numbers()->symbols()]],
        );
        if ($validacao->fails()) {
            foreach ($validacao->errors()->all() as $erro) {
                $this->error($erro);
            }

            return self::FAILURE;
        }

        $user = User::create([
            'name' => $this->argument('nome'),
            'email' => $email,
            'departamento' => $this->option('departamento'),
            'password' => $senha,
            'ativo' => true,
        ]);
        $user->forceFill(['email_verified_at' => now()])->save();
        $user->assignRole(Roles::ADMIN_TI);

        $this->info("Admin TI criado: {$email}. No primeiro login chega o código de verificação por e-mail.");

        return self::SUCCESS;
    }
}
