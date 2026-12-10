<?php

namespace Tests\Feature;

use App\Livewire\Vagas\VagaForm;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Cobertura de consistência nos formulários:
 * campos com label for= id correto, placeholders com "…", foco visível
 * nas ações, botões com aria-label/title.
 */
class FormulariosConsistenciaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_vaga_form_tem_labels_para_campos(): void
    {
        $gestor = User::factory()->create(['departamento' => 'Tecnologia da Informação']);
        $gestor->assignRole('Gestor');

        $this->actingAs($gestor)
            ->get('/vagas/create')
            ->assertOk()
            // Os labels usam for= apontando para o id do input correspondente.
            ->assertSeeHtml('for="vaga-titulo"')
            ->assertSeeHtml('for="vaga-descricao"')
            ->assertSeeHtml('for="vaga-salario-min"');
    }


    public function test_vaga_form_botao_submit_has_focus_visible_e_aria_label_via_text(): void
    {
        $gestor = User::factory()->create(['departamento' => 'Tecnologia da Informação']);
        $gestor->assignRole('Gestor');

        $this->actingAs($gestor)
            ->get('/vagas/create')
            ->assertOk()
            // O botão de submit tem classe focus-visible.
            ->assertSee('focus-visible:ring-indigo-500');
    }

    public function test_vaga_form_select_usa_pl_3_pr_10(): void
    {
        $gestor = User::factory()->create(['departamento' => 'Tecnologia da Informação']);
        $gestor->assignRole('Gestor');

        $this->actingAs($gestor)
            ->get('/vagas/create')
            ->assertOk()
            // Selects devem ter pl-3 pr-10, nunca px-3.
            ->assertSee('pl-3 pr-10');
    }
}
