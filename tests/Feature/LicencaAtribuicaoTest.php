<?php

namespace Tests\Feature;

use App\Models\Equipamento;
use App\Models\Licenca;
use App\Models\LicencaAtribuicao;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Services\DesligamentoFlowService;
use App\Services\LicencaAtribuicaoService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

/**
 * Atribuições de licença: consumo de assentos, bloqueios e liberação
 * via desligamento.
 */
class LicencaAtribuicaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarLicenca(array $atributos = []): Licenca
    {
        return Licenca::create(array_merge([
            'software'          => 'Adobe Photoshop',
            'tipo'              => 'por_usuario',
            'quantidade_total'  => 3,
            'quantidade_em_uso' => 0,
            'data_aquisicao'    => now(),
        ], $atributos));
    }

    public function test_atribuir_consome_assento(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $usuario = User::factory()->create();
        $licenca = $this->criarLicenca();

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Licencas\LicencaForm::class, ['licenca' => $licenca])
            ->set('atribuir_usuario_id', $usuario->id)
            ->call('atribuir')
            ->assertHasNoErrors();

        $this->assertSame(1, $licenca->atribuicoesAtivas()->count());
        $this->assertSame(1, $licenca->fresh()->quantidade_em_uso);
    }

    public function test_bloqueia_sem_assento_livre(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $licenca = $this->criarLicenca(['quantidade_total' => 1, 'quantidade_em_uso' => 1]);

        $usuario = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Licencas\LicencaForm::class, ['licenca' => $licenca])
            ->set('atribuir_usuario_id', $usuario->id)
            ->call('atribuir')
            ->assertHasErrors('licenca');
    }

    public function test_bloqueia_licenca_vencida(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $licenca = $this->criarLicenca(['validade' => now()->subDay()]);

        $usuario = User::factory()->create();

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Licencas\LicencaForm::class, ['licenca' => $licenca])
            ->set('atribuir_usuario_id', $usuario->id)
            ->call('atribuir')
            ->assertHasErrors('licenca');
    }

    public function test_liberar_devolve_assento(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $usuario = User::factory()->create();
        $licenca = $this->criarLicenca();

        $atribuicao = LicencaAtribuicaoService::atribuir($licenca, null, $usuario->id);

        $this->assertSame(1, $licenca->fresh()->quantidade_em_uso);

        Livewire::actingAs($admin)
            ->test(\App\Livewire\Licencas\LicencaForm::class, ['licenca' => $licenca])
            ->call('liberar', $atribuicao->id);

        $this->assertSame(0, $licenca->atribuicoesAtivas()->count());
        $this->assertSame(0, $licenca->fresh()->quantidade_em_uso);
    }

    public function test_desligamento_libera_licencas_do_colaborador(): void
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');
        $rh = User::factory()->create();
        $rh->assignRole('RH Principal');
        $adminTi = User::factory()->create();
        $adminTi->assignRole('Admin TI');
        $colaborador = User::factory()->create(['ativo' => true]);

        $licenca = $this->criarLicenca();
        $atribuicao = LicencaAtribuicaoService::atribuir($licenca, null, $colaborador->id);

        $this->assertSame(1, $licenca->fresh()->quantidade_em_uso);

        $desligamento = \App\Models\Desligamento::create([
            'colaborador_id'        => $colaborador->id,
            'gestor_solicitante_id' => $gestor->id,
            'motivo'                => 'demissao',
            'data_desligamento'     => now(),
            'status'                => 'aprovado',
        ]);

        DesligamentoFlowService::executar($desligamento, $adminTi);

        $this->assertSame(0, $licenca->atribuicoesAtivas()->count());
        $this->assertSame(0, $licenca->fresh()->quantidade_em_uso);
        $this->assertNotNull($atribuicao->fresh()->liberada_em);
    }

    public function test_atribuir_equipamento_funciona(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $licenca = $this->criarLicenca();
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);
        $equipamento = Equipamento::create([
            'patrimonio'    => 'PAT-001',
            'tipo_id'       => $tipo->id,
            'marca'         => 'Dell',
            'modelo'        => 'Latitude 5440',
            'status'        => 'disponivel',
            'data_aquisicao' => now()->subYear(),
        ]);

        $atribuicao = LicencaAtribuicaoService::atribuir($licenca, $equipamento->id, null);

        $this->assertSame(1, $licenca->atribuicoesAtivas()->count());
        $this->assertSame($equipamento->id, $atribuicao->equipamento_id);
        $this->assertNull($atribuicao->usuario_id);
    }

    public function test_nao_permite_sem_alvo(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $licenca = $this->criarLicenca();

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        LicencaAtribuicaoService::atribuir($licenca, null, null);
    }
}
