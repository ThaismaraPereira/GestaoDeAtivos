<?php

namespace Tests\Feature;

use App\Models\DispositivoConfiavel;
use App\Models\User;
use App\Services\DispositivoConfiavelService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Str;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Tests\TestCase;

/**
 * RNF03 mantém o 2FA obrigatório para perfis sensíveis — estes testes
 * cobrem o mecanismo de "dispositivo confiável" que evita repetir o
 * desafio a cada login no mesmo navegador, sem tornar o 2FA opcional.
 */
class DispositivoConfiavelTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_login_pula_2fa_quando_dispositivo_ja_e_confiavel(): void
    {
        $admin = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $admin->assignRole('Admin TI');

        $token = Str::random(64);
        DispositivoConfiavel::create([
            'usuario_id' => $admin->id,
            'token_hash' => hash('sha256', $token),
            'expira_em' => now()->addDays(30),
        ]);

        Livewire::withCookie("dispositivo_confiavel_{$admin->id}", $token);

        Volt::test('pages.auth.login')
            ->set('form.email', $admin->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertRedirect(route('dashboard', absolute: false));

        $this->assertAuthenticatedAs($admin);
        $this->assertTrue(session('two_factor_verified'));
    }

    public function test_login_ainda_exige_2fa_quando_dispositivo_esta_expirado(): void
    {
        $admin = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $admin->assignRole('Admin TI');

        $token = Str::random(64);
        DispositivoConfiavel::create([
            'usuario_id' => $admin->id,
            'token_hash' => hash('sha256', $token),
            'expira_em' => now()->subDay(),
        ]);

        Livewire::withCookie("dispositivo_confiavel_{$admin->id}", $token);

        Volt::test('pages.auth.login')
            ->set('form.email', $admin->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertRedirect(route('2fa.challenge'));

        $this->assertFalse(session('two_factor_verified'));
    }

    public function test_login_exige_2fa_quando_cookie_nao_corresponde_a_nenhum_dispositivo(): void
    {
        $admin = User::factory()->create(['password' => bcrypt('senha-teste')]);
        $admin->assignRole('Admin TI');

        Livewire::withCookie("dispositivo_confiavel_{$admin->id}", Str::random(64));

        Volt::test('pages.auth.login')
            ->set('form.email', $admin->email)
            ->set('form.password', 'senha-teste')
            ->call('login')
            ->assertRedirect(route('2fa.challenge'));
    }

    public function test_confiar_grava_dispositivo_e_enfileira_cookie(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $this->actingAs($admin);

        DispositivoConfiavelService::confiar($admin);

        $this->assertDatabaseCount('dispositivos_confiaveis', 1);
        $this->assertTrue(Cookie::hasQueued("dispositivo_confiavel_{$admin->id}"));
    }

    public function test_usuario_pode_revogar_um_dispositivo_confiavel(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $dispositivo = DispositivoConfiavel::create([
            'usuario_id' => $admin->id,
            'token_hash' => hash('sha256', Str::random(64)),
            'expira_em' => now()->addDays(30),
        ]);

        $this->actingAs($admin);

        Volt::test('profile.trusted-devices')
            ->call('revogar', $dispositivo->id);

        $this->assertDatabaseCount('dispositivos_confiaveis', 0);
    }

    public function test_usuario_pode_revogar_todos_os_dispositivos_confiaveis(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        foreach (range(1, 3) as $i) {
            DispositivoConfiavel::create([
                'usuario_id' => $admin->id,
                'token_hash' => hash('sha256', Str::random(64)),
                'expira_em' => now()->addDays(30),
            ]);
        }

        $this->actingAs($admin);

        Volt::test('profile.trusted-devices')->call('revogarTodos');

        $this->assertDatabaseCount('dispositivos_confiaveis', 0);
    }
}
