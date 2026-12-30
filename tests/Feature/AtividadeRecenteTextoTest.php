<?php

namespace Tests\Feature;

use App\Livewire\DashboardStats;
use App\Models\User;
use App\Services\AuditLogService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class AtividadeRecenteTextoTest extends TestCase
{
    use RefreshDatabase;

    public function test_confiar_no_proprio_dispositivo_e_agora_mesmo(): void
    {
        $this->seed(RolesSeeder::class);
        $admin = User::factory()->create(['name' => 'Admin Teste']);
        $admin->assignRole('Admin TI');
        $this->actingAs($admin);

        AuditLogService::registrar('confiar_dispositivo', $admin, null, []);

        Livewire::test(DashboardStats::class)
            ->assertSee('confiou em um novo dispositivo por 30 dias')
            ->assertDontSee('dispositivo para um usuário')
            ->assertSee('agora mesmo')
            ->assertDontSee('há 0 segundo');
    }
}
