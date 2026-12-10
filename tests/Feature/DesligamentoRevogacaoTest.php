<?php

namespace Tests\Feature;

use App\Console\Commands\ProcessarDesligamentos;
use App\Livewire\Desligamentos\DesligamentoIndex;
use App\Models\Chip;
use App\Models\Desligamento;
use App\Models\Equipamento;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Services\DesligamentoFlowService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** RF24/RF25: revogação de acessos agendada + devolução automática de equipamento/chip. */
class DesligamentoRevogacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarDesligamentoAprovado(User $colaborador, User $gestor): Desligamento
    {
        $desligamento = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo' => 'demissao',
            'data_desligamento' => now(),
            'status' => 'aprovado',
        ]);

        return $desligamento;
    }

    public function test_executar_agora_devolve_equipamento_e_desvincula_chip(): void
    {
        $gestor      = User::factory()->create();
        $adminTi     = User::factory()->create();
        $colaborador = User::factory()->create(['ativo' => true]);

        $gestor->assignRole('Gestor');
        $adminTi->assignRole('Admin TI');

        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        $equipamento = Equipamento::create([
            'patrimonio' => 'PAT-0001', 'tipo_id' => $tipo->id, 'marca' => 'Dell', 'modelo' => 'Latitude',
            'status' => 'em_uso', 'usuario_id' => $colaborador->id, 'data_aquisicao' => now(),
        ]);
        $chip = Chip::create([
            'numero' => '11999999999', 'operadora' => 'Vivo', 'status' => 'ativo', 'usuario_id' => $colaborador->id,
        ]);

        $desligamento = $this->criarDesligamentoAprovado($colaborador, $gestor);

        Livewire::actingAs($adminTi)->test(DesligamentoIndex::class)->call('executar', $desligamento->id);

        $this->assertSame('executado', $desligamento->fresh()->status);
        $this->assertFalse($colaborador->fresh()->ativo);

        $equipamento = $equipamento->fresh();
        // Objetivo específico (b): não volta direto ao estoque — passa pela avaliação de devolução.
        $this->assertSame('aguardando_avaliacao', $equipamento->status);
        $this->assertNull($equipamento->usuario_id);

        $chip = $chip->fresh();
        $this->assertSame('inativo', $chip->status);
        $this->assertNull($chip->usuario_id);

        $this->assertDatabaseHas('desligamento_audit_log', ['desligamento_id' => $desligamento->id, 'acao' => 'executar']);
    }

    public function test_agendamento_so_executa_automaticamente_no_horario_certo(): void
    {
        $gestor      = User::factory()->create();
        $adminTi     = User::factory()->create();
        $colaborador = User::factory()->create(['ativo' => true]);

        $gestor->assignRole('Gestor');
        $adminTi->assignRole('Admin TI');

        $desligamento = $this->criarDesligamentoAprovado($colaborador, $gestor);

        // Agenda pra daqui a 1 hora — não deve executar agora.
        Livewire::actingAs($adminTi)
            ->test(DesligamentoIndex::class)
            ->call('abrirModal', $desligamento->id, 'agendar')
            ->set('dataHoraRevogacao', now()->addHour()->format('Y-m-d\TH:i'))
            ->call('confirmarAcao');

        $this->assertSame('aprovado', $desligamento->fresh()->status);
        $this->assertNotNull($desligamento->fresh()->acesso_bloqueado_em);

        $this->artisan(ProcessarDesligamentos::class)->assertSuccessful();
        $this->assertSame('aprovado', $desligamento->fresh()->status, 'Não deveria executar antes do horário agendado.');
        $this->assertTrue($colaborador->fresh()->ativo);

        // Reagenda pro passado (simula chegada do horário) e roda o scheduler de novo.
        DesligamentoFlowService::agendarRevogacao($desligamento->fresh(), $adminTi, now()->subMinute()->toDateTimeString());
        $this->artisan(ProcessarDesligamentos::class)->assertSuccessful();

        $this->assertSame('executado', $desligamento->fresh()->status);
        $this->assertFalse($colaborador->fresh()->ativo);
    }

    public function test_apenas_ti_designado_pode_agendar_revogacao(): void
    {
        $gestor        = User::factory()->create();
        $adminTi       = User::factory()->create(); // colaborador do TI sendo desligado
        $adminTiBackup = User::factory()->create();

        $gestor->assignRole('Gestor');
        $adminTi->assignRole('Admin TI');
        $adminTiBackup->assignRole('Admin TI Backup');

        $desligamento = $this->criarDesligamentoAprovado($adminTi, $gestor);
        $desligamento->update(['ti_designado_id' => $adminTiBackup->id]);

        $this->assertFalse($adminTi->can('agendarRevogacao', $desligamento->fresh()));
        $this->assertTrue($adminTiBackup->can('agendarRevogacao', $desligamento->fresh()));
    }
}
