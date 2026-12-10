<?php

namespace Tests\Feature;

use App\Livewire\Ativos\EquipamentoForm;
use App\Models\Equipamento;
use App\Models\EquipamentoAtribuicao;
use App\Models\EquipamentoManutencao;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Objetivo específico (b): avaliação do equipamento devolvido no desligamento —
 * separa desgaste natural de mau uso e decide se volta ao estoque ou vai para
 * manutenção.
 */
class EquipamentoAvaliacaoDevolucaoTest extends TestCase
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

    private function equipamentoDevolvido(?User $ultimoUsuario = null): Equipamento
    {
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);

        $equipamento = Equipamento::create([
            'patrimonio' => 'PAT-0001', 'tipo_id' => $tipo->id, 'marca' => 'Dell', 'modelo' => 'Latitude',
            'status' => 'aguardando_avaliacao', 'usuario_id' => null, 'data_aquisicao' => now(),
        ]);

        if ($ultimoUsuario) {
            // Histórico do uso anterior — base do "colaborador avaliado".
            EquipamentoAtribuicao::create([
                'equipamento_id' => $equipamento->id,
                'usuario_id' => $ultimoUsuario->id,
                'inicio' => now()->subMonths(6),
                'fim' => now(),
                'motivo' => 'devolução por desligamento',
            ]);
        }

        return $equipamento;
    }

    public function test_avaliacao_sem_dano_devolve_ao_estoque(): void
    {
        $admin = $this->adminTi();
        $colaborador = User::factory()->create();
        $equipamento = $this->equipamentoDevolvido($colaborador);

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoEstado', 'sem_dano')
            ->set('avaliacaoCausa', 'desgaste_natural')
            ->set('avaliacaoDescricao', 'Equipamento em bom estado, apenas marcas de uso.')
            ->call('avaliarDevolucao')
            ->assertHasNoErrors();

        $this->assertSame('disponivel', $equipamento->fresh()->status);

        $registro = EquipamentoManutencao::where('tipo', 'avaliacao_devolucao')->firstOrFail();
        $this->assertSame($colaborador->id, $registro->colaborador_avaliado_id);
        $this->assertNull($registro->gravidade_dano);
        $this->assertFalse($registro->cobrar_colaborador);
    }

    public function test_dano_leve_devolve_ao_estoque_com_gravidade_leve(): void
    {
        $admin = $this->adminTi();
        $equipamento = $this->equipamentoDevolvido();

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoEstado', 'dano_leve')
            ->set('avaliacaoCausa', 'indeterminada')
            ->set('avaliacaoDescricao', 'Risco superficial na tampa.')
            ->call('avaliarDevolucao')
            ->assertHasNoErrors();

        $this->assertSame('disponivel', $equipamento->fresh()->status);
        $this->assertDatabaseHas('equipamento_manutencoes', [
            'equipamento_id' => $equipamento->id,
            'tipo' => 'avaliacao_devolucao',
            'gravidade_dano' => 'leve',
        ]);
    }

    public function test_dano_moderado_envia_para_manutencao(): void
    {
        $admin = $this->adminTi();
        $equipamento = $this->equipamentoDevolvido();

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoEstado', 'dano_moderado')
            ->set('avaliacaoCausa', 'desgaste_natural')
            ->set('avaliacaoDescricao', 'Bateria viciada e dobradiça folgada.')
            ->call('avaliarDevolucao')
            ->assertHasNoErrors();

        $this->assertSame('manutencao', $equipamento->fresh()->status);
    }

    public function test_dano_grave_por_mau_uso_permite_cobrar_do_colaborador(): void
    {
        $admin = $this->adminTi();
        $colaborador = User::factory()->create();
        $equipamento = $this->equipamentoDevolvido($colaborador);

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoEstado', 'dano_grave')
            ->set('avaliacaoCausa', 'mau_uso')
            ->set('avaliacaoDescricao', 'Tela quebrada por queda.')
            ->set('avaliacaoCusto', '850.00')
            ->set('avaliacaoCobrar', true)
            ->call('avaliarDevolucao')
            ->assertHasNoErrors();

        $this->assertSame('manutencao', $equipamento->fresh()->status);
        $this->assertDatabaseHas('equipamento_manutencoes', [
            'equipamento_id' => $equipamento->id,
            'tipo' => 'avaliacao_devolucao',
            'causa' => 'mau_uso',
            'cobrar_colaborador' => true,
            'colaborador_avaliado_id' => $colaborador->id,
        ]);
    }

    public function test_cobranca_negada_quando_causa_nao_e_mau_uso(): void
    {
        $admin = $this->adminTi();
        $equipamento = $this->equipamentoDevolvido();

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoEstado', 'dano_grave')
            ->set('avaliacaoCausa', 'desgaste_natural')
            ->set('avaliacaoDescricao', 'Desgaste pelo tempo de uso.')
            // Marca depois de escolher a causa: simula requisição forjada, que
            // a validação do servidor precisa recusar mesmo assim.
            ->set('avaliacaoCobrar', true)
            ->call('avaliarDevolucao')
            ->assertHasErrors('avaliacaoCobrar');

        // Nada gravado nem alterado quando a validação falha.
        $this->assertSame('aguardando_avaliacao', $equipamento->fresh()->status);
        $this->assertDatabaseCount('equipamento_manutencoes', 0);
    }

    public function test_avaliacao_so_vale_para_equipamento_aguardando_avaliacao(): void
    {
        $admin = $this->adminTi();
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        $equipamento = Equipamento::create([
            'patrimonio' => 'PAT-0002', 'tipo_id' => $tipo->id, 'marca' => 'Dell', 'modelo' => 'X',
            'status' => 'disponivel', 'usuario_id' => null, 'data_aquisicao' => now(),
        ]);

        Livewire::actingAs($admin)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('avaliacaoDescricao', 'Tentativa indevida.')
            ->call('avaliarDevolucao')
            ->assertHasErrors('avaliacaoEstado');

        $this->assertDatabaseCount('equipamento_manutencoes', 0);
    }

    public function test_colaborador_nao_pode_avaliar_devolucao(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $equipamento = $this->equipamentoDevolvido();

        $this->assertTrue($colaborador->cannot('update', $equipamento));
    }
}
