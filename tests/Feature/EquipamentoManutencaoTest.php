<?php

namespace Tests\Feature;

use App\Livewire\Ativos\EquipamentoForm;
use App\Models\Equipamento;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/** RF01: histórico de manutenções e avaliação de danos do equipamento. */
class EquipamentoManutencaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarEquipamento(?int $usuarioId = null): Equipamento
    {
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);

        return Equipamento::create([
            'patrimonio' => 'PAT-0001', 'tipo_id' => $tipo->id, 'marca' => 'Dell', 'modelo' => 'Latitude',
            'status' => $usuarioId ? 'em_uso' : 'disponivel', 'usuario_id' => $usuarioId, 'data_aquisicao' => now(),
        ]);
    }

    public function test_manutencao_corretiva_move_equipamento_para_manutencao(): void
    {
        $adminTi = User::factory()->create();
        $adminTi->assignRole('Admin TI');

        $equipamento = $this->criarEquipamento();

        Livewire::actingAs($adminTi)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('manutencaoTipo', 'manutencao_corretiva')
            ->set('manutencaoDescricao', 'Troca de teclado com defeito.')
            ->set('manutencaoData', now()->toDateString())
            ->call('registrarManutencao')
            ->assertHasNoErrors();

        $this->assertSame('manutencao', $equipamento->fresh()->status);
        $this->assertDatabaseHas('equipamento_manutencoes', [
            'equipamento_id' => $equipamento->id,
            'tipo' => 'manutencao_corretiva',
        ]);
    }

    public function test_avaliacao_de_dano_registra_gravidade_sem_mudar_status(): void
    {
        $adminTi = User::factory()->create();
        $adminTi->assignRole('Admin TI');

        $equipamento = $this->criarEquipamento();

        Livewire::actingAs($adminTi)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('manutencaoTipo', 'avaliacao_dano')
            ->set('manutencaoDescricao', 'Tela com trinca no canto superior.')
            ->set('manutencaoGravidade', 'moderado')
            ->set('manutencaoData', now()->toDateString())
            ->call('registrarManutencao')
            ->assertHasNoErrors();

        $this->assertSame('disponivel', $equipamento->fresh()->status);
        $this->assertDatabaseHas('equipamento_manutencoes', [
            'equipamento_id' => $equipamento->id,
            'tipo' => 'avaliacao_dano',
            'gravidade_dano' => 'moderado',
        ]);
    }

    public function test_concluir_manutencao_volta_equipamento_para_em_uso_quando_ha_responsavel(): void
    {
        $adminTi     = User::factory()->create();
        $colaborador = User::factory()->create();
        $adminTi->assignRole('Admin TI');
        $colaborador->assignRole('Colaborador');

        $equipamento = $this->criarEquipamento($colaborador->id);
        $equipamento->update(['status' => 'manutencao']);

        Livewire::actingAs($adminTi)
            ->test(EquipamentoForm::class, ['equipamento' => $equipamento])
            ->set('conclusaoDescricao', 'Peça trocada e testada.')
            ->call('concluirManutencao')
            ->assertHasNoErrors();

        $this->assertSame('em_uso', $equipamento->fresh()->status);
        $this->assertDatabaseHas('equipamento_manutencoes', [
            'equipamento_id' => $equipamento->id,
            'tipo' => 'manutencao_concluida',
        ]);
    }

    public function test_colaborador_nao_pode_registrar_manutencao(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $equipamento = $this->criarEquipamento();

        $this->assertTrue($colaborador->cannot('update', $equipamento));
    }
}
