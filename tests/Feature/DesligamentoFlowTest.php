<?php

namespace Tests\Feature;

use App\Livewire\Desligamentos\DesligamentoForm;
use App\Livewire\Desligamentos\DesligamentoIndex;
use App\Models\Desligamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** RF21-RF23: sigilo, roteamento por conflito de interesse e fluxo de aprovação/execução. */
class DesligamentoFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_fluxo_completo_desativa_conta_do_colaborador(): void
    {
        $gestor      = User::factory()->create();
        $rhPrincipal = User::factory()->create();
        $adminTi     = User::factory()->create();
        $colaborador = User::factory()->create(['ativo' => true]);

        $gestor->assignRole('Gestor');
        $rhPrincipal->assignRole('RH Principal');
        $adminTi->assignRole('Admin TI');

        Livewire::actingAs($gestor)
            ->test(DesligamentoForm::class)
            ->set('colaborador_id', $colaborador->id)
            ->set('motivo', 'demissao')
            ->set('data_desligamento', now()->toDateString())
            ->call('salvar')
            ->assertHasNoErrors();

        $desligamento = Desligamento::firstOrFail();
        $this->assertSame('pendente', $desligamento->status);
        $this->assertTrue($desligamento->sigilo);
        // Sem conflito de interesse: nenhum designado alternativo é necessário.
        $this->assertNull($desligamento->rh_designado_id);
        $this->assertNull($desligamento->ti_designado_id);

        // RH Principal aprova
        Livewire::actingAs($rhPrincipal)
            ->test(DesligamentoIndex::class)
            ->call('abrirModal', $desligamento->id, 'aprovar')
            ->set('justificativa', 'Documentação conferida, desligamento aprovado.')
            ->call('confirmarAcao');

        $this->assertSame('aprovado', $desligamento->fresh()->status);

        // Admin TI executa a revogação — a conta do colaborador precisa ser desativada
        Livewire::actingAs($adminTi)->test(DesligamentoIndex::class)->call('executar', $desligamento->id);

        $desligamento = $desligamento->fresh();
        $this->assertSame('executado', $desligamento->status);
        $this->assertNotNull($desligamento->acesso_bloqueado_em);
        $this->assertFalse($colaborador->fresh()->ativo);
        $this->assertDatabaseHas('desligamento_audit_log', ['desligamento_id' => $desligamento->id, 'acao' => 'executar']);
    }

    public function test_admin_ti_so_ve_desligamento_apos_aprovacao(): void
    {
        $gestor      = User::factory()->create();
        $adminTi     = User::factory()->create();
        $colaborador = User::factory()->create();

        $gestor->assignRole('Gestor');
        $adminTi->assignRole('Admin TI');

        $pendente = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo' => 'demissao',
            'data_desligamento' => now(),
            'status' => 'pendente',
        ]);

        $aprovado = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo' => 'demissao',
            'data_desligamento' => now(),
            'status' => 'aprovado',
        ]);

        $this->assertFalse($adminTi->can('view', $pendente));
        $this->assertTrue($adminTi->can('view', $aprovado));
    }

    public function test_colaborador_nunca_ve_o_proprio_desligamento(): void
    {
        $gestor      = User::factory()->create();
        $autoridade  = User::factory()->create();
        $colaborador = User::factory()->create();

        $gestor->assignRole('Gestor');
        $autoridade->assignRole('Autoridade');
        $colaborador->assignRole('Autoridade'); // mesmo com um perfil "poderoso", nunca vê o próprio processo

        $desligamento = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo' => 'demissao',
            'data_desligamento' => now(),
            'status' => 'pendente',
        ]);

        $this->assertFalse($colaborador->can('view', $desligamento));
        $this->assertTrue($autoridade->can('view', $desligamento));
    }

    public function test_colaborador_do_ti_aciona_backup_e_exclui_admin_ti_principal(): void
    {
        $gestor        = User::factory()->create();
        $autoridade    = User::factory()->create();
        $adminTi       = User::factory()->create(); // colaborador sendo desligado
        $adminTiBackup = User::factory()->create();

        $gestor->assignRole('Gestor');
        $autoridade->assignRole('Autoridade');
        $adminTi->assignRole('Admin TI');
        $adminTiBackup->assignRole('Admin TI Backup');

        Livewire::actingAs($gestor)
            ->test(DesligamentoForm::class)
            ->set('colaborador_id', $adminTi->id)
            ->set('motivo', 'demissao')
            ->set('data_desligamento', now()->toDateString())
            ->call('salvar');

        $desligamento = Desligamento::firstOrFail();
        $this->assertSame($adminTiBackup->id, $desligamento->ti_designado_id);

        // Autoridade aprova pra liberar a etapa de execução
        \App\Services\DesligamentoFlowService::aprovar($desligamento, $autoridade, 'Aprovado pela Autoridade.');

        // O próprio Admin TI (colaborador) não pode executar; o backup designado pode.
        $this->assertFalse($adminTi->can('executar', $desligamento->fresh()));
        $this->assertTrue($adminTiBackup->can('executar', $desligamento->fresh()));
    }

    public function test_colaborador_do_rh_principal_aciona_secundario_e_exclui_rh_principal(): void
    {
        $gestor      = User::factory()->create();
        $rhPrincipal = User::factory()->create(); // colaborador sendo desligado
        $rhSecundario = User::factory()->create();

        $gestor->assignRole('Gestor');
        $rhPrincipal->assignRole('RH Principal');
        $rhSecundario->assignRole('RH Secundário');

        Livewire::actingAs($gestor)
            ->test(DesligamentoForm::class)
            ->set('colaborador_id', $rhPrincipal->id)
            ->set('motivo', 'demissao')
            ->set('data_desligamento', now()->toDateString())
            ->call('salvar');

        $desligamento = Desligamento::firstOrFail();
        $this->assertSame($rhSecundario->id, $desligamento->rh_designado_id);

        // O RH Principal (colaborador) não vê nem aprova; o RH Secundário designado sim.
        $this->assertFalse($rhPrincipal->can('view', $desligamento));
        $this->assertFalse($rhPrincipal->can('aprovar', $desligamento));
        $this->assertTrue($rhSecundario->can('aprovar', $desligamento));
    }
}
