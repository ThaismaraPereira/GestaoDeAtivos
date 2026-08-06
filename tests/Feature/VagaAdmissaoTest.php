<?php

namespace Tests\Feature;

use App\Console\Commands\ProcessarStatusVagas;
use App\Livewire\Vagas\CandidaturaIndex;
use App\Livewire\Vagas\VagaIndex;
use App\Models\Candidatura;
use App\Models\User;
use App\Models\Vaga;
use App\Notifications\PrevisaoInicioNotification;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * RF13-RF17: cadeia de admissão — candidato aprovado, documentação,
 * exame + previsão de início, reagendamento e confirmação de início.
 */
class VagaAdmissaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarVagaEmSelecao(User $gestor): Vaga
    {
        return Vaga::create([
            'titulo' => 'Analista de Suporte',
            'departamento' => 'TI',
            'descricao' => 'desc',
            'tipo_contrato' => 'clt',
            'modalidade' => 'remoto',
            'status' => 'em_selecao',
            'criado_por' => $gestor->id,
        ]);
    }

    public function test_fluxo_completo_de_admissao_rf13_a_rf17(): void
    {
        Notification::fake();

        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');

        $vaga = $this->criarVagaEmSelecao($gestor);
        $candidatura = Candidatura::create([
            'vaga_id' => $vaga->id, 'nome' => 'Maria', 'email' => 'maria@example.com', 'status' => 'aprovado',
        ]);

        // RF13: RH registra o candidato aprovado
        Livewire::actingAs($rh)
            ->test(CandidaturaIndex::class, ['vaga' => $vaga])
            ->call('registrarAprovado', $candidatura->id);

        $vaga = $vaga->fresh();
        $this->assertSame('aguardando_documentacao', $vaga->status);
        $this->assertSame($candidatura->id, $vaga->candidatura_aprovada_id);

        // RF14: RH confirma documentação recebida
        Livewire::actingAs($rh)->test(VagaIndex::class)->call('confirmarDocumentacao', $vaga->id);
        $vaga = $vaga->fresh();
        $this->assertSame('agendando_exame', $vaga->status);

        // RF15: RH agenda exame e registra previsão de início
        $previsao = now()->addDays(5)->toDateString();
        Livewire::actingAs($rh)
            ->test(VagaIndex::class)
            ->call('abrirModal', $vaga->id, 'registrar_exame')
            ->set('previsaoInicio', $previsao)
            ->call('confirmarAcao');

        $vaga = $vaga->fresh();
        $this->assertSame('aguardando_inicio', $vaga->status);
        $this->assertSame($previsao, $vaga->previsao_inicio->toDateString());

        // RF16: RH reagenda o início com justificativa
        $novaData = now()->addDays(10)->toDateString();
        Livewire::actingAs($rh)
            ->test(VagaIndex::class)
            ->call('abrirModal', $vaga->id, 'reagendar_inicio')
            ->set('novaData', $novaData)
            ->set('justificativa', 'Candidato solicitou adiamento por motivos pessoais.')
            ->call('confirmarAcao');

        $vaga = $vaga->fresh();
        $this->assertSame('inicio_reagendado', $vaga->status);
        $this->assertSame($novaData, $vaga->previsao_inicio->toDateString());

        // RF17: RH confirma o início do colaborador -> vaga preenchida
        Livewire::actingAs($rh)->test(VagaIndex::class)->call('confirmarInicio', $vaga->id);
        $vaga = $vaga->fresh();
        $this->assertSame('preenchida', $vaga->status);

        $this->assertDatabaseHas('vaga_movimentacoes', ['vaga_id' => $vaga->id, 'tipo' => 'reagendamento']);
    }

    public function test_scheduler_notifica_rh_no_dia_da_previsao_de_inicio_sem_duplicar(): void
    {
        Notification::fake();

        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');

        $vaga = $this->criarVagaEmSelecao($gestor);
        $vaga->update(['status' => 'aguardando_inicio', 'previsao_inicio' => now()->toDateString()]);

        $this->artisan(ProcessarStatusVagas::class)->assertSuccessful();

        Notification::assertSentTo($rh, PrevisaoInicioNotification::class);

        // Rodar de novo no mesmo dia não deve duplicar a notificação
        Notification::fake();
        $this->artisan(ProcessarStatusVagas::class)->assertSuccessful();
        Notification::assertNothingSent();
    }

    public function test_apenas_rh_pode_conduzir_a_admissao(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $vaga = $this->criarVagaEmSelecao($gestor);
        $vaga->update(['status' => 'aguardando_documentacao']);

        $this->assertTrue($gestor->cannot('confirmarDocumentacao', $vaga->fresh()));
    }
}
