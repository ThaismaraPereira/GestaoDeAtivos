<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Volt\Volt;
use Tests\TestCase;

class AuthSegurancaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_perfil_sensivel_e_redirecionado_para_o_desafio_2fa(): void
    {
        $admin = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $admin->assignRole('Admin TI');

        Volt::test('pages.auth.login')
            ->set('form.email', $admin->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertRedirect(route('2fa.challenge'));

        $this->assertAuthenticatedAs($admin);
        $this->assertFalse(session('two_factor_verified'));
    }

    public function test_perfil_comum_acessa_direto_sem_2fa(): void
    {
        $colaborador = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $colaborador->assignRole('Colaborador');

        Volt::test('pages.auth.login')
            ->set('form.email', $colaborador->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertRedirect(route('dashboard', absolute: false));
    }

    public function test_usuario_inativo_nao_consegue_logar(): void
    {
        $desligado = User::factory()->create([
            'password' => bcrypt('senha-teste'),
            'ativo'    => false,
        ]);
        $desligado->assignRole('Colaborador');

        Volt::test('pages.auth.login')
            ->set('form.email', $desligado->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertHasErrors('form.email');

        $this->assertGuest();
    }
}
