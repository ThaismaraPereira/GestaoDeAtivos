<?php

namespace Tests\Feature;

use App\Livewire\Vagas\CandidaturaIndex;
use App\Livewire\Vagas\VagaStatusSeletivoManager;
use App\Models\User;
use App\Models\Vaga;
use App\Models\VagaStatusSeletivo;
use Database\Seeders\RolesSeeder;
use Database\Seeders\VagaStatusSeletivoSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VagaStatusSeletivoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
        $this->seed(VagaStatusSeletivoSeeder::class);
    }

    public function test_rh_pode_cadastrar_nova_etapa_seletiva(): void
    {
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');

        Livewire::actingAs($rh)
            ->test(VagaStatusSeletivoManager::class)
            ->set('nome', 'dinamica_personalizada')
            ->set('ordem', '7')
            ->call('salvar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('vaga_status_seletivo', ['nome' => 'dinamica_personalizada']);
    }

    public function test_gestor_nao_pode_gerenciar_etapas_seletivas(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $this->assertTrue($gestor->cannot('viewAny', VagaStatusSeletivo::class));
        $this->assertTrue($gestor->cannot('create', VagaStatusSeletivo::class));
    }

    public function test_candidatura_index_reflete_etapa_cadastrada_pelo_rh(): void
    {
        $rh     = User::factory()->create();
        $gestor = User::factory()->create();
        $rh->assignRole('RH Principal');
        $gestor->assignRole('Gestor');

        Livewire::actingAs($rh)
            ->test(VagaStatusSeletivoManager::class)
            ->set('nome', 'dinamica_personalizada')
            ->set('ordem', '7')
            ->call('salvar');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'em_selecao',
            'criado_por' => $gestor->id,
        ]);

        Livewire::actingAs($rh)
            ->test(CandidaturaIndex::class, ['vaga' => $vaga])
            ->assertSet('statusDisponiveis', fn ($lista) => in_array('dinamica_personalizada', $lista, true));
    }

    public function test_etapa_inativa_nao_aparece_na_lista_de_candidatura(): void
    {
        $rh     = User::factory()->create();
        $gestor = User::factory()->create();
        $rh->assignRole('RH Principal');
        $gestor->assignRole('Gestor');

        VagaStatusSeletivo::where('nome', 'triagem')->update(['ativo' => false]);

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'em_selecao',
            'criado_por' => $gestor->id,
        ]);

        Livewire::actingAs($rh)
            ->test(CandidaturaIndex::class, ['vaga' => $vaga])
            ->assertSet('statusDisponiveis', fn ($lista) => ! in_array('triagem', $lista, true));
    }
}
