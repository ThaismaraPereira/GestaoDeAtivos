<?php

namespace Tests\Feature;

use App\Livewire\Vagas\VagaForm;
use App\Livewire\Vagas\VagaIndex;
use App\Models\User;
use App\Models\Vaga;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class VagaFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarVagaRascunho(User $gestor): Vaga
    {
        // Departamento agora é herdado do perfil de quem abre a vaga (não é
        // mais digitado no formulário) — o gestor de teste precisa ter um.
        if (blank($gestor->departamento)) {
            $gestor->update(['departamento' => 'TI']);
        }

        Livewire::actingAs($gestor)
            ->test(VagaForm::class)
            ->set('titulo', 'Desenvolvedor PHP')
            ->set('descricao', 'Vaga para desenvolvedor backend.')
            ->call('salvar')
            ->assertHasNoErrors();

        return Vaga::firstOrFail();
    }

    public function test_fluxo_completo_rascunho_ate_em_divulgacao_sem_adendo(): void
    {
        $gestor    = User::factory()->create();
        $aprovador = User::factory()->create();
        $adminTi   = User::factory()->create();
        $gestor->assignRole('Gestor');
        $aprovador->assignRole('Aprovador');
        $adminTi->assignRole('Admin TI');

        $vaga = $this->criarVagaRascunho($gestor);
        $this->assertSame('rascunho', $vaga->status);

        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('enviarParaAprovacao', $vaga->id);
        $this->assertSame('aguardando_aprovacao', $vaga->fresh()->status);

        // Aprovador aprova sem adendo -> vai direto pro TI
        Livewire::actingAs($aprovador)->test(VagaIndex::class)->call('aprovar', $vaga->id);
        $this->assertSame('aguardando_ti', $vaga->fresh()->status);

        // TI confirma disponibilidade -> em divulgação
        Livewire::actingAs($adminTi)->test(VagaIndex::class)->call('confirmarDisponibilidadeTi', $vaga->id);
        $this->assertSame('em_divulgacao', $vaga->fresh()->status);

        $this->assertDatabaseHas('vaga_aprovacoes', ['vaga_id' => $vaga->id, 'decisao' => 'aprovado']);
        $this->assertDatabaseHas('vaga_disponibilidade_ti', ['vaga_id' => $vaga->id, 'disponivel' => true]);
        $this->assertDatabaseCount('vaga_movimentacoes', 3); // aprovação, TI e a mudança para aguardando_ti
    }

    public function test_aprovacao_com_adendo_exige_reconhecimento_do_gestor(): void
    {
        $gestor    = User::factory()->create();
        $aprovador = User::factory()->create();
        $gestor->assignRole('Gestor');
        $aprovador->assignRole('Aprovador');

        $vaga = $this->criarVagaRascunho($gestor);
        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('enviarParaAprovacao', $vaga->id);

        Livewire::actingAs($aprovador)
            ->test(VagaIndex::class)
            ->set('adendo', 'Ajustar faixa salarial antes de publicar.')
            ->call('abrirModal', $vaga->id, 'aprovar_adendo')
            ->set('adendo', 'Ajustar faixa salarial antes de publicar.')
            ->call('confirmarAcao');

        $vaga = $vaga->fresh();
        $this->assertSame('aprovada_com_adendo', $vaga->status);

        // Outro gestor não pode reconhecer o adendo de vaga alheia
        $outroGestor = User::factory()->create();
        $outroGestor->assignRole('Gestor');
        $this->assertTrue($outroGestor->cannot('reconhecerAdendo', $vaga));
        $this->assertTrue($gestor->can('reconhecerAdendo', $vaga));

        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('reconhecerAdendo', $vaga->id);
        $this->assertSame('aguardando_ti', $vaga->fresh()->status);
    }

    public function test_autoridade_pode_vetar_vaga_em_qualquer_etapa_nao_finalizada(): void
    {
        $gestor     = User::factory()->create();
        $autoridade = User::factory()->create();
        $gestor->assignRole('Gestor');
        $autoridade->assignRole('Autoridade');

        $vaga = $this->criarVagaRascunho($gestor);

        Livewire::actingAs($autoridade)
            ->test(VagaIndex::class)
            ->call('abrirModal', $vaga->id, 'vetar')
            ->set('justificativa', 'Reestruturação interna cancelou a posição.')
            ->call('confirmarAcao');

        $this->assertSame('encerrada_autoridade', $vaga->fresh()->status);
        $this->assertDatabaseHas('vaga_aprovacoes', [
            'vaga_id' => $vaga->id,
            'tipo' => 'encerramento_autoridade',
            'decisao' => 'encerrado',
        ]);

        // Vaga já finalizada não pode mais ser vetada
        $this->assertTrue($autoridade->cannot('vetar', $vaga->fresh()));
    }

    public function test_ti_indisponivel_com_custo_vai_para_aprovacao_de_custo(): void
    {
        $gestor    = User::factory()->create();
        $aprovador = User::factory()->create();
        $adminTi   = User::factory()->create();
        $gestor->assignRole('Gestor');
        $aprovador->assignRole('Aprovador');
        $adminTi->assignRole('Admin TI');

        $vaga = $this->criarVagaRascunho($gestor);
        Livewire::actingAs($gestor)->test(VagaIndex::class)->call('enviarParaAprovacao', $vaga->id);
        Livewire::actingAs($aprovador)->test(VagaIndex::class)->call('aprovar', $vaga->id);

        Livewire::actingAs($adminTi)
            ->test(VagaIndex::class)
            ->call('abrirModal', $vaga->id, 'ti_custo')
            ->set('prazoDias', '10')
            ->set('custoEstimado', '3500.00')
            ->call('confirmarAcao');

        $this->assertSame('aguardando_custo', $vaga->fresh()->status);
        $this->assertDatabaseHas('vaga_disponibilidade_ti', [
            'vaga_id' => $vaga->id,
            'disponivel' => false,
            'prazo_dias' => 10,
        ]);

        // Aprovador aprova o custo -> como há prazo futuro, vai para aguardando_recursos
        Livewire::actingAs($aprovador)
            ->test(VagaIndex::class)
            ->call('abrirModal', $vaga->id, 'custo_aprovar')
            ->call('confirmarAcao');

        $this->assertSame('aguardando_recursos', $vaga->fresh()->status);
    }

    public function test_colaborador_nao_pode_criar_vaga(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->assertTrue($colaborador->cannot('create', Vaga::class));
    }

    public function test_departamento_da_vaga_e_sempre_o_do_gestor_que_abriu(): void
    {
        $gestor = User::factory()->create(['departamento' => 'Financeiro']);
        $gestor->assignRole('Gestor');

        $vaga = $this->criarVagaRascunho($gestor);

        $this->assertSame('Financeiro', $vaga->departamento);
    }

    public function test_gestor_sem_departamento_nao_consegue_abrir_vaga(): void
    {
        $gestor = User::factory()->create(['departamento' => null]);
        $gestor->assignRole('Gestor');

        Livewire::actingAs($gestor)->test(VagaForm::class)->assertStatus(403);
    }
}
