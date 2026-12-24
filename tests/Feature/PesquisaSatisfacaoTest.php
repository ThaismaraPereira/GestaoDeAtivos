<?php

namespace Tests\Feature;

use App\Livewire\Satisfacao\PesquisaSatisfacaoForm;
use App\Livewire\Satisfacao\PesquisaSatisfacaoResultados;
use App\Models\PesquisaSatisfacao;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Pesquisa de satisfação (objetivo específico c, escala Likert 1 a 5):
 * envio, validação, limite de uma resposta a cada 30 dias e acesso aos
 * resultados restrito ao Admin TI.
 */
class PesquisaSatisfacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function usuario(string $role = 'Colaborador'): User
    {
        $usuario = User::factory()->create();
        $usuario->assignRole($role);

        return $usuario;
    }

    private function respostasValidas(): array
    {
        return [
            'facilidade_navegacao' => '5',
            'eficiencia' => '4',
            'satisfacao_geral' => '4',
            'acessibilidade' => '3',
        ];
    }

    public function test_colaborador_pode_responder_pesquisa(): void
    {
        $colaborador = $this->usuario();

        Livewire::actingAs($colaborador)
            ->test(PesquisaSatisfacaoForm::class)
            ->set($this->respostasValidas())
            ->set('comentario', 'Sistema fácil de usar.')
            ->call('enviar')
            ->assertHasNoErrors();

        $this->assertDatabaseHas('pesquisas_satisfacao', [
            'usuario_id' => $colaborador->id,
            'facilidade_navegacao' => 5,
            'eficiencia' => 4,
            'satisfacao_geral' => 4,
            'acessibilidade' => 3,
            'comentario' => 'Sistema fácil de usar.',
        ]);

        // A resposta gera trilha de auditoria.
        $this->assertDatabaseHas('logs_auditoria', [
            'entidade' => 'PesquisaSatisfacao',
            'acao' => 'criar',
        ]);
    }

    public function test_nota_fora_da_escala_likert_e_recusada(): void
    {
        $colaborador = $this->usuario();

        Livewire::actingAs($colaborador)
            ->test(PesquisaSatisfacaoForm::class)
            ->set($this->respostasValidas())
            ->set('satisfacao_geral', '6')
            ->set('acessibilidade', '0')
            ->call('enviar')
            ->assertHasErrors(['satisfacao_geral', 'acessibilidade']);

        $this->assertDatabaseCount('pesquisas_satisfacao', 0);
    }

    public function test_pergunta_em_branco_e_obrigatoria(): void
    {
        $colaborador = $this->usuario();

        Livewire::actingAs($colaborador)
            ->test(PesquisaSatisfacaoForm::class)
            ->set('facilidade_navegacao', '4')
            ->call('enviar')
            ->assertHasErrors(['eficiencia', 'satisfacao_geral', 'acessibilidade']);
    }

    public function test_usuario_nao_pode_responder_duas_vezes_em_30_dias(): void
    {
        $colaborador = $this->usuario();

        PesquisaSatisfacao::create([
            'usuario_id' => $colaborador->id,
            'facilidade_navegacao' => 4,
            'eficiencia' => 4,
            'satisfacao_geral' => 4,
            'acessibilidade' => 4,
        ]);

        Livewire::actingAs($colaborador)
            ->test(PesquisaSatisfacaoForm::class)
            ->set($this->respostasValidas())
            ->call('enviar')
            ->assertHasErrors('geral');

        $this->assertDatabaseCount('pesquisas_satisfacao', 1);
    }

    public function test_apos_30_dias_o_usuario_pode_responder_de_novo(): void
    {
        $colaborador = $this->usuario();

        $antiga = PesquisaSatisfacao::create([
            'usuario_id' => $colaborador->id,
            'facilidade_navegacao' => 2,
            'eficiencia' => 2,
            'satisfacao_geral' => 2,
            'acessibilidade' => 2,
        ]);
        $antiga->forceFill(['created_at' => now()->subDays(31)])->saveQuietly();

        Livewire::actingAs($colaborador)
            ->test(PesquisaSatisfacaoForm::class)
            ->set($this->respostasValidas())
            ->call('enviar')
            ->assertHasNoErrors();

        $this->assertDatabaseCount('pesquisas_satisfacao', 2);
    }

    public function test_resultados_acessiveis_apenas_ao_admin_ti(): void
    {
        $admin = $this->usuario('Admin TI');
        $colaborador = $this->usuario();

        $this->assertTrue($admin->can('viewRespostas', PesquisaSatisfacao::class));
        $this->assertTrue($colaborador->cannot('viewRespostas', PesquisaSatisfacao::class));

        // A rota de resultados nega o Colaborador; a de resposta é liberada.
        $this->actingAs($admin)->withSession(['two_factor_verified' => true])
            ->get('/pesquisa-satisfacao/resultados')->assertOk();
        $this->actingAs($colaborador)
            ->get('/pesquisa-satisfacao/resultados')->assertForbidden();
        $this->actingAs($colaborador)
            ->get('/pesquisa-satisfacao')->assertOk();
    }

    public function test_resultados_calculam_media_distribuicao_e_total(): void
    {
        $admin = $this->usuario('Admin TI');

        $usuarios = [];
        foreach (range(1, 2) as $i) {
            $usuarios[$i] = User::factory()->create();
        }

        PesquisaSatisfacao::create([
            'usuario_id' => $usuarios[1]->id,
            'facilidade_navegacao' => 5, 'eficiencia' => 5,
            'satisfacao_geral' => 5, 'acessibilidade' => 5,
        ]);
        PesquisaSatisfacao::create([
            'usuario_id' => $usuarios[2]->id,
            'facilidade_navegacao' => 3, 'eficiencia' => 3,
            'satisfacao_geral' => 3, 'acessibilidade' => 3,
        ]);

        Livewire::actingAs($admin)
            ->test(PesquisaSatisfacaoResultados::class)
            ->assertViewHas('total', 2)
            ->assertViewHas('medias', fn (array $medias) => $medias['facilidade_navegacao'] === 4.0)
            ->assertViewHas('distribuicoes', function (array $distribuicoes) {
                $faixas = collect($distribuicoes['satisfacao_geral'])->keyBy('nota');

                return $faixas[5]['total'] === 1
                    && $faixas[3]['total'] === 1
                    && $faixas[1]['total'] === 0;
            });
    }

    public function test_convidado_e_redirecionado_para_o_login(): void
    {
        $this->get('/pesquisa-satisfacao')->assertRedirect(route('login'));
        $this->get('/pesquisa-satisfacao/resultados')->assertRedirect(route('login'));
    }
}
