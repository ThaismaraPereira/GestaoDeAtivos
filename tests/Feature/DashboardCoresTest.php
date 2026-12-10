<?php

namespace Tests\Feature;

use App\Livewire\DashboardStats;
use App\Models\Equipamento;
use App\Models\Licenca;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Cobre o bug das barras vazias no dashboard: as classes Tailwind das
 * cores das barras são literais (não montadas dinamicamente), e as cores
 * da legenda devem aparecer junto com os totais.
 */
class DashboardCoresTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_dashboard_barras_por_status_tem_cores_nao_vazias(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        Equipamento::create([
            'patrimonio' => 'PAT-COR-1',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'em_uso',
            'data_aquisicao' => now(),
            'valor_aquisicao' => 5000,
        ]);
        Equipamento::create([
            'patrimonio' => 'PAT-COR-2',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'disponivel',
            'data_aquisicao' => now(),
            'valor_aquisicao' => 5000,
        ]);

        $this->actingAs($admin);

        Livewire::test(DashboardStats::class)
            ->assertSee('Por status')
            ->assertSee('Em uso')
            ->assertSee('Disponível')
            // As cores das barras devem aparecer como classes literais (não vazias).
            ->assertSee('bg-indigo-500')
            ->assertSee('bg-slate-400');
    }

    public function test_dashboard_barras_por_departamento_tem_cores_nao_vazias(): void
    {
        $admin = User::factory()->create(['departamento' => 'Tecnologia da Informação']);
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        Equipamento::create([
            'patrimonio' => 'PAT-DEP-1',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'em_uso',
            'usuario_id' => $admin->id,
            'data_aquisicao' => now(),
            'valor_aquisicao' => 5000,
        ]);

        $this->actingAs($admin);

        Livewire::test(DashboardStats::class)
            ->assertSee('Por departamento')
            ->assertSee('Tecnologia da Informação')
            // A legenda deve ter a cor da bolinha correspondente.
            ->assertSee('bg-indigo-500');
    }

    public function test_dashboard_alerta_vencimentos_aparece_quando_ha_garantia_proxima(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        Equipamento::create([
            'patrimonio' => 'PAT-ALERT-1',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'em_uso',
            'data_aquisicao' => now(),
            'valor_aquisicao' => 5000,
            'garantia_ate' => now()->addDays(10), // vence em breve
        ]);

        $this->actingAs($admin);

        Livewire::test(DashboardStats::class)
            ->assertSee('Atenção: vencimentos próximos')
            ->assertSeeHtml('<strong>1</strong> equipamento(s) com garantia vencendo');
    }

    public function test_dashboard_alerta_licencas_vencendo_aparece(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        // Garante que não há equipamentos criando alerta extra.
        $tipo = TipoEquipamento::create(['nome' => 'Servidor']);
        Equipamento::create([
            'patrimonio' => 'PAT-LIC-1',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'disponivel',
            'data_aquisicao' => now(),
            'valor_aquisicao' => 28000,
            'garantia_ate' => now()->addYears(2), // sem alerta de garantia
        ]);

        // Cria uma licença vencendo em 5 dias.
        Licenca::create([
            'software' => 'Teste Licença Dashboard',
            'tipo' => 'assinatura',
            'quantidade_total' => 5,
            'quantidade_em_uso' => 3,
            'fornecedor' => 'Fornecedor Teste',
            'data_aquisicao' => now()->subMonths(6),
            'validade' => now()->addDays(5),
            'valor' => 1000,
        ]);

        $this->actingAs($admin);

        Livewire::test(DashboardStats::class)
            ->assertSee('Atenção: vencimentos próximos')
            ->assertSeeHtml('<strong>1</strong> licença(s) vencendo');
    }
}
