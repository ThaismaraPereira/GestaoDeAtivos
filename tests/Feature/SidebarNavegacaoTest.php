<?php

namespace Tests\Feature;

use App\Livewire\Vagas\VagaIndex;
use App\Models\User;
use App\Models\Vaga;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Cobre a barra lateral fixa (sidebar) no desktop e a gaveta mobile:
 * seções visíveis, links corretos, botão hamburger e marca de item ativo.
 */
class SidebarNavegacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_dashboard_renderiza_com_sidebar_e_links_de_navegacao(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $this->actingAs($gestor)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ativos de TI') // seção sidebar
            ->assertSee('Equipamentos')
            ->assertSee('Licenças')
            ->assertSee('Recrutamento e seleção')
            ->assertSee('Pessoas');
    }

    public function test_sidebar_nao_mostra_link_admin_para_colaborador(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->actingAs($colaborador)
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Ativos de TI')
            ->assertSee('Pesquisa de satisfação')
            ->assertDontSee('Administração');
    }

    public function test_dashboard_mostra_item_ativo_equipamentos(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/equipamentos')
            ->assertOk()
            ->assertSee('Equipamentos'); // título da página
    }

    public function test_dashboard_mostra_sino_de_notificacoes(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Notificações'); // aria-label do sino
    }

    public function test_dashboard_mostra_menu_usuario_com_perfil_e_sair(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Perfil')
            ->assertSee('Sair');
    }

    public function test_dashboard_mostra_botao_hamburger_no_mobile(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        // O botão hamburger existe no HTML (lg:hidden) — verifica pelo aria-label.
        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Abrir menu de navegação');
    }

    public function test_dashboard_link_skip_to_content(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/dashboard')
            ->assertOk()
            ->assertSee('Pular para o conteúdo'); // skip-to-content link
    }
}
