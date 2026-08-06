<?php

namespace Tests\Feature;

use App\Livewire\Vagas\VagaIndex;
use App\Models\User;
use App\Models\Vaga;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** RF18: destinatários de notificação selecionáveis por movimentação. */
class VagaEnvolvidosTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_movimentacao_gera_envolvidos_padrao_com_gestor_e_rh(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');
        $aprovador = User::factory()->create();
        $aprovador->assignRole('Aprovador');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'rascunho',
            'criado_por' => $gestor->id,
        ]);

        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('enviarParaAprovacao', $vaga->id);

        $movimentacao = $vaga->fresh()->ultimaMovimentacao();
        $this->assertNotNull($movimentacao);

        $envolvidosIds = $movimentacao->envolvidos()->pluck('usuario_id')->all();
        $this->assertContains($gestor->id, $envolvidosIds);
        $this->assertContains($rh->id, $envolvidosIds);
        $this->assertNotContains($aprovador->id, $envolvidosIds);
    }

    public function test_rh_pode_ajustar_destinatarios_da_movimentacao(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');
        $aprovador = User::factory()->create();
        $aprovador->assignRole('Aprovador');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'rascunho',
            'criado_por' => $gestor->id,
        ]);

        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('enviarParaAprovacao', $vaga->id);
        $movimentacao = $vaga->fresh()->ultimaMovimentacao();

        Livewire::actingAs($rh)
            ->test(VagaIndex::class)
            ->call('abrirGerenciarEnvolvidos', $vaga->id)
            ->assertSet('movimentacaoEnvolvidosId', $movimentacao->id)
            ->set('envolvidosSelecionados', [$aprovador->id])
            ->call('salvarEnvolvidos');

        $envolvidosIds = $movimentacao->fresh()->envolvidos()->pluck('usuario_id')->all();
        $this->assertSame([$aprovador->id], $envolvidosIds);
    }

    public function test_gestor_nao_pode_gerenciar_envolvidos(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'rascunho',
            'criado_por' => $gestor->id,
        ]);

        $this->assertTrue($gestor->cannot('gerenciarEnvolvidos', $vaga));
    }
}
