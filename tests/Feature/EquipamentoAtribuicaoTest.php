<?php

namespace Tests\Feature;

use App\Models\Desligamento;
use App\Models\Equipamento;
use App\Models\EquipamentoAtribuicao;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Services\DesligamentoFlowService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Objetivo específico (b): histórico de uso por colaborador — toda mudança de
 * responsável no equipamento precisa fechar a atribuição aberta e abrir uma
 * nova, inclusive quando a mudança vem do fluxo de desligamento.
 */
class EquipamentoAtribuicaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarEquipamento(array $atributos = []): Equipamento
    {
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);

        return Equipamento::create(array_merge([
            'patrimonio' => 'PAT-0001',
            'tipo_id' => $tipo->id,
            'marca' => 'Dell',
            'modelo' => 'Latitude',
            'status' => 'disponivel',
            'usuario_id' => null,
            'data_aquisicao' => now(),
        ], $atributos));
    }

    public function test_cadastro_com_usuario_abre_atribuicao(): void
    {
        $colaborador = User::factory()->create();

        $equipamento = $this->criarEquipamento([
            'status' => 'em_uso',
            'usuario_id' => $colaborador->id,
        ]);

        $atribuicao = $equipamento->atribuicoes()->firstOrFail();
        $this->assertSame($colaborador->id, $atribuicao->usuario_id);
        $this->assertNull($atribuicao->fim);
        $this->assertTrue($atribuicao->emUso());
    }

    public function test_cadastro_sem_usuario_nao_cria_atribuicao(): void
    {
        $equipamento = $this->criarEquipamento();

        $this->assertSame(0, $equipamento->atribuicoes()->count());
    }

    public function test_troca_de_responsavel_fecha_a_anterior_e_abre_nova(): void
    {
        $ana = User::factory()->create();
        $bruno = User::factory()->create();

        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $ana->id]);

        $equipamento->update(['usuario_id' => $bruno->id]);

        $this->assertSame(2, $equipamento->atribuicoes()->count());

        $anterior = EquipamentoAtribuicao::where('usuario_id', $ana->id)->firstOrFail();
        $this->assertNotNull($anterior->fim);

        $atual = EquipamentoAtribuicao::where('usuario_id', $bruno->id)->firstOrFail();
        $this->assertNull($atual->fim);
    }

    public function test_atualizar_outro_campo_nao_mexe_no_historico(): void
    {
        $colaborador = User::factory()->create();
        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $colaborador->id]);

        $equipamento->update(['observacoes' => 'Arranhão na tampa.']);

        $this->assertSame(1, $equipamento->atribuicoes()->count());
        $this->assertNull($equipamento->atribuicoes()->first()->fim);
    }

    public function test_remocao_de_usuario_fecha_atribuicao_sem_abrir_nova(): void
    {
        $colaborador = User::factory()->create();
        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $colaborador->id]);

        $equipamento->update(['usuario_id' => null, 'status' => 'disponivel']);

        $atribuicao = EquipamentoAtribuicao::firstOrFail();
        $this->assertNotNull($atribuicao->fim);
        $this->assertSame(1, EquipamentoAtribuicao::count());
    }

    public function test_desligamento_fecha_a_atribuicao_do_colaborador(): void
    {
        $gestor = User::factory()->create();
        $rh = User::factory()->create();
        $adminTi = User::factory()->create();
        $colaborador = User::factory()->create(['ativo' => true]);

        $gestor->assignRole('Gestor');
        $rh->assignRole('RH Principal');
        $adminTi->assignRole('Admin TI');

        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $colaborador->id]);

        $desligamento = Desligamento::create([
            'colaborador_id' => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo' => 'demissao',
            'data_desligamento' => now(),
            'status' => 'aprovado',
        ]);

        DesligamentoFlowService::executar($desligamento, $adminTi);

        $atribuicao = EquipamentoAtribuicao::where('equipamento_id', $equipamento->id)->firstOrFail();
        $this->assertSame($colaborador->id, $atribuicao->usuario_id);
        $this->assertNotNull($atribuicao->fim);
        $this->assertSame(1, EquipamentoAtribuicao::count());

        // Objetivo específico (b): o log do desligamento fala em avaliação, não em estoque.
        $log = \App\Models\DesligamentoAuditLog::where('desligamento_id', $desligamento->id)
            ->where('acao', 'executar')
            ->firstOrFail();
        $this->assertStringContainsString('enviado(s) para avaliação', $log->detalhe);
        $this->assertStringNotContainsString('devolvido(s) ao estoque', $log->detalhe);
    }

    public function test_duracao_de_cada_atribuicao_e_tempo_total_de_uso(): void
    {
        $ana = User::factory()->create();
        $bruno = User::factory()->create();

        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $ana->id]);

        // Simula posse de 10 dias da Ana, encerrada.
        EquipamentoAtribuicao::query()->update([
            'inicio' => now()->subDays(10),
            'fim' => now(),
        ]);

        // Bruno recebe o equipamento há 5 dias (atribuição aberta).
        $equipamento->update(['usuario_id' => $bruno->id]);
        EquipamentoAtribuicao::where('usuario_id', $bruno->id)->update(['inicio' => now()->subDays(5)]);

        $equipamento->refresh()->load('atribuicoes');

        $duracoes = $equipamento->atribuicoes->map(fn (EquipamentoAtribuicao $a) => $a->duracaoEmDias())->all();
        $this->assertSame([5, 10], $duracoes); // mais recente primeiro

        $this->assertSame(15, $equipamento->tempoTotalDeUsoEmDias());
        $this->assertSame($bruno->id, $equipamento->ultimoUsuarioDaAtribuicao()?->id);
    }

    public function test_atribuicoes_somem_quando_equipamento_e_excluido(): void
    {
        $colaborador = User::factory()->create();
        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $colaborador->id]);

        $equipamento->delete();

        $this->assertSame(0, EquipamentoAtribuicao::count());
    }

    public function test_tela_de_edicao_mostra_historico_de_uso(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $colaborador = User::factory()->create(['name' => 'João Pereira Alves']);

        $equipamento = $this->criarEquipamento(['status' => 'em_uso', 'usuario_id' => $colaborador->id]);

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Ativos\EquipamentoForm::class, ['equipamento' => $equipamento])
            ->assertSee('Histórico de uso')
            ->assertSee('João Pereira Alves')
            ->assertSee('em uso')
            ->assertSee('Total:');
    }
}
