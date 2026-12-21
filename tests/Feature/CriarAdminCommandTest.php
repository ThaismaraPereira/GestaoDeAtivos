<?php

namespace Tests\Feature;

use App\Models\User;
use App\Support\Roles;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CriarAdminCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_cria_admin_ti_com_senha_forte(): void
    {
        $this->artisan('ativos:criar-admin', ['email' => 'TI@Rline.com.br', 'nome' => 'Admin Rline'])
            ->expectsQuestion('Senha (mín. 12 caracteres, letras, números e símbolo)', 'Forte#Senha2026')
            ->expectsQuestion('Repita a senha', 'Forte#Senha2026')
            ->assertSuccessful();

        $user = User::where('email', 'ti@rline.com.br')->firstOrFail();
        $this->assertTrue($user->hasRole(Roles::ADMIN_TI));
        $this->assertTrue($user->ativo);
        $this->assertNotSame('Forte#Senha2026', $user->password);
    }

    public function test_recusa_senha_fraca(): void
    {
        $this->artisan('ativos:criar-admin', ['email' => 'ti@rline.com.br', 'nome' => 'Admin'])
            ->expectsQuestion('Senha (mín. 12 caracteres, letras, números e símbolo)', 'fraca')
            ->expectsQuestion('Repita a senha', 'fraca')
            ->assertFailed();

        $this->assertDatabaseMissing('users', ['email' => 'ti@rline.com.br']);
    }
}
