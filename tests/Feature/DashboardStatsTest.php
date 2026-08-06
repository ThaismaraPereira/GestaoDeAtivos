<?php

namespace Tests\Feature;

use App\Livewire\DashboardStats;
use App\Models\Equipamento;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * RF04: cobre a montagem de dados do painel (App\Livewire\DashboardStats) —
 * a lógica de quais seções cada perfil vê, e se a tela renderiza sem erro
 * com e sem dados cadastrados.
 */
class DashboardStatsTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_dashboard_renderiza_secao_de_ativos_para_qualquer_perfil(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->actingAs($colaborador)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ativos de TI')
            ->assertDontSee('Recrutamento e seleção')
            ->assertDontSee('Desligamentos');
    }

    public function test_dashboard_mostra_secao_de_vagas_para_perfil_com_acesso_ao_modulo(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $this->actingAs($gestor)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Recrutamento e seleção');
    }

    public function test_dashboard_mostra_secao_de_desligamentos_para_rh_principal(): void
    {
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');

        // RH Principal é perfil sensível (RNF03) — precisa da sessão de 2FA
        // já verificada, senão o middleware redireciona pro desafio.
        $this->actingAs($rh)
            ->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Desligamentos');
    }

    public function test_dashboard_renderiza_com_equipamentos_cadastrados(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        Equipamento::create([
            'patrimonio' => 'PAT-TEST-1',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'em_uso',
            'data_aquisicao' => now(),
        ]);

        // Admin TI também é perfil sensível (RNF03) — mesma observação acima.
        $this->actingAs($admin)
            ->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Por status')
            ->assertSee('Em uso');
    }

    public function test_dashboard_mostra_distribuicao_por_departamento(): void
    {
        $admin = User::factory()->create(['departamento' => 'Tecnologia da Informação']);
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        Equipamento::create([
            'patrimonio' => 'PAT-TEST-2',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'em_uso',
            'usuario_id' => $admin->id,
            'data_aquisicao' => now(),
        ]);

        $this->actingAs($admin)
            ->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Por departamento')
            ->assertSee('Tecnologia da Informação');
    }

    public function test_equipamento_sem_usuario_cai_em_sem_departamento(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Servidor']);
        Equipamento::create([
            'patrimonio' => 'PAT-TEST-3',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Teste',
            'status' => 'disponivel',
            'usuario_id' => null,
            'data_aquisicao' => now(),
        ]);

        $this->actingAs($admin)
            ->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Sem departamento');
    }

    public function test_filtro_por_tipo_restringe_a_distribuicao_de_equipamentos(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $notebook = TipoEquipamento::create(['nome' => 'Notebook']);
        $monitor = TipoEquipamento::create(['nome' => 'Monitor']);

        Equipamento::create([
            'patrimonio' => 'PAT-NB-1', 'tipo_id' => $notebook->id, 'marca' => 'Dell', 'modelo' => 'X',
            'status' => 'em_uso', 'data_aquisicao' => now(),
        ]);
        Equipamento::create([
            'patrimonio' => 'PAT-MN-1', 'tipo_id' => $monitor->id, 'marca' => 'Dell', 'modelo' => 'Y',
            'status' => 'manutencao', 'data_aquisicao' => now(),
        ]);

        $this->actingAs($colaborador);

        // Sem filtro: as duas distribuições aparecem.
        Livewire::test(DashboardStats::class)
            ->assertSee('Em uso')
            ->assertSee('Manutenção')
            ->set('filtroTipo', (string) $notebook->id)
            // Com o filtro em Notebook: só sobra o equipamento em uso.
            ->assertSee('Em uso')
            ->assertDontSee('Manutenção');
    }
}
