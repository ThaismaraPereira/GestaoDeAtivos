<?php

namespace Tests\Feature;

use App\Livewire\Chips\ChipForm;
use App\Livewire\Chips\ChipIndex;
use App\Models\Chip;
use App\Models\User;
use App\Notifications\VencimentoProximoNotification;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Fidelidade e cancelamento de chips (objetivo específico c): situação
 * contratual, multa atual, validação de datas, filtro da listagem e o
 * alerta de fidelidade terminando nos próximos 30 dias.
 */
class ChipFidelidadeTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function adminTi(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');

        return $admin;
    }

    private function criarChip(array $atributos = []): Chip
    {
        return Chip::create(array_merge([
            'numero' => '(41) 90000-0000',
            'operadora' => 'Vivo',
            'status' => 'ativo',
        ], $atributos));
    }

    public function test_chip_com_fidelidade_no_futuro_esta_com_fidelidade_e_tem_multa(): void
    {
        $chip = $this->criarChip([
            'contrato_inicio' => now()->subMonths(6)->toDateString(),
            'fidelidade_ate' => now()->addMonths(6)->toDateString(),
            'multa_cancelamento' => 350.50,
        ]);

        $this->assertSame('com_fidelidade', $chip->situacaoContrato());
        $this->assertSame(350.50, $chip->multaAtual());
    }

    public function test_chip_sem_fidelidade_ou_com_fidelidade_vencida_esta_livre_e_sem_multa(): void
    {
        $semFidelidade = $this->criarChip(['numero' => '(41) 90000-0001']);

        $vencida = $this->criarChip([
            'numero' => '(41) 90000-0002',
            'contrato_inicio' => now()->subYears(2)->toDateString(),
            'fidelidade_ate' => now()->subDay()->toDateString(),
            'multa_cancelamento' => 500,
        ]);

        $this->assertSame('livre_para_cancelar', $semFidelidade->situacaoContrato());
        $this->assertSame(0.0, $semFidelidade->multaAtual());

        $this->assertSame('livre_para_cancelar', $vencida->situacaoContrato());
        // Multa cadastrada não é cobrada depois do fim da fidelidade.
        $this->assertSame(0.0, $vencida->multaAtual());
    }

    public function test_ultimo_dia_de_fidelidade_ainda_conta_como_fidelidade(): void
    {
        $chip = $this->criarChip([
            'contrato_inicio' => now()->subYear()->toDateString(),
            'fidelidade_ate' => now()->toDateString(),
            'multa_cancelamento' => 100,
        ]);

        $this->assertSame('com_fidelidade', $chip->situacaoContrato());
        $this->assertSame(100.0, $chip->multaAtual());
    }

    public function test_form_salva_campos_de_fidelidade(): void
    {
        $admin = $this->adminTi();

        Livewire::actingAs($admin)
            ->test(ChipForm::class)
            ->set('numero', '(41) 91111-1111')
            ->set('operadora', 'Claro')
            ->set('contrato_inicio', '2026-01-01')
            ->set('fidelidade_ate', '2027-01-01')
            ->set('multa_cancelamento', '250.00')
            ->call('salvar')
            ->assertHasNoErrors();

        $chip = Chip::where('numero', '(41) 91111-1111')->firstOrFail();
        $this->assertSame('2027-01-01', $chip->fidelidade_ate->toDateString());
        $this->assertSame('2026-01-01', $chip->contrato_inicio->toDateString());
        $this->assertSame(250.00, (float) $chip->multa_cancelamento);
    }

    public function test_form_recusa_fidelidade_anterior_ao_inicio_do_contrato(): void
    {
        $admin = $this->adminTi();

        Livewire::actingAs($admin)
            ->test(ChipForm::class)
            ->set('numero', '(41) 92222-2222')
            ->set('operadora', 'Tim')
            ->set('contrato_inicio', '2026-06-01')
            ->set('fidelidade_ate', '2026-01-01')
            ->call('salvar')
            ->assertHasErrors('fidelidade_ate');

        $this->assertDatabaseMissing('chips', ['numero' => '(41) 92222-2222']);
    }

    public function test_colaborador_nao_pode_editar_chip(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $chip = $this->criarChip();

        $this->assertTrue($colaborador->cannot('update', $chip));
    }

    public function test_indice_filtra_por_situacao_do_contrato(): void
    {
        $admin = $this->adminTi();

        $this->criarChip([
            'numero' => '(41) 93333-3333',
            'contrato_inicio' => now()->subMonths(3)->toDateString(),
            'fidelidade_ate' => now()->addMonths(9)->toDateString(),
            'multa_cancelamento' => 400,
        ]);
        $this->criarChip(['numero' => '(41) 94444-4444']); // sem fidelidade

        Livewire::actingAs($admin)
            ->test(ChipIndex::class)
            ->set('filterSituacao', 'com_fidelidade')
            ->assertSee('(41) 93333-3333')
            ->assertDontSee('(41) 94444-4444');

        Livewire::actingAs($admin)
            ->test(ChipIndex::class)
            ->set('filterSituacao', 'livre_para_cancelar')
            ->assertSee('(41) 94444-4444')
            ->assertDontSee('(41) 93333-3333');
    }

    public function test_comando_alerta_fidelidade_terminando_nos_proximos_30_dias(): void
    {
        Notification::fake();

        $admin = $this->adminTi();

        $this->criarChip([
            'numero' => '(41) 95555-5555',
            'contrato_inicio' => now()->subYear()->toDateString(),
            'fidelidade_ate' => now()->addDays(10)->toDateString(),
            'multa_cancelamento' => 150,
        ]);
        // Fora da janela: fidelidade só termina daqui a 3 meses.
        $this->criarChip([
            'numero' => '(41) 96666-6666',
            'contrato_inicio' => now()->toDateString(),
            'fidelidade_ate' => now()->addMonths(3)->toDateString(),
        ]);

        $this->artisan('ativos:alertar-vencimentos')->assertSuccessful();

        Notification::assertSentTo($admin, VencimentoProximoNotification::class, function (VencimentoProximoNotification $notificacao) use ($admin) {
            $dados = $notificacao->toArray($admin);

            return $dados['chips']->contains('(41) 95555-5555')
                && ! $dados['chips']->contains('(41) 96666-6666');
        });
    }
}
