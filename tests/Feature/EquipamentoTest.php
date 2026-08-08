<?php

namespace Tests\Feature;

use App\Livewire\Ativos\EquipamentoForm;
use App\Models\Equipamento;
use App\Models\LogAuditoria;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class EquipamentoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_admin_ti_pode_cadastrar_equipamento(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class)
            ->set('patrimonio', 'PAT-0001')
            ->set('tipo_id', $tipo->id)
            ->set('marca', 'Dell')
            ->set('modelo', 'Latitude 5420')
            ->set('data_aquisicao', '2026-01-10')
            ->call('salvar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('equipamentos', ['patrimonio' => 'PAT-0001']);

        // A mutação precisa ter gerado um registro imutável de auditoria
        $this->assertDatabaseHas('logs_auditoria', [
            'entidade' => 'Equipamento',
            'acao'     => 'criar',
        ]);
    }

    public function test_colaborador_nao_pode_cadastrar_equipamento(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->assertTrue($colaborador->cannot('create', Equipamento::class));
    }

    /**
     * Diagrama de casos de uso do Módulo de Ativos (Proposta_Validacao.pdf)
     * só lista Admin TI e Colaborador como atores — RH e demais perfis não
     * devem enxergar o módulo de Ativos.
     */
    public function test_rh_nao_pode_ver_equipamentos(): void
    {
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');

        $this->assertTrue($rh->cannot('viewAny', Equipamento::class));
    }

    public function test_colaborador_pode_ver_equipamentos(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->assertTrue($colaborador->can('viewAny', Equipamento::class));
    }
}
