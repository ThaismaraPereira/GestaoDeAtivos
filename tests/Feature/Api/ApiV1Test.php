<?php

namespace Tests\Feature\Api;

use App\Models\Chip;
use App\Models\Equipamento;
use App\Models\Licenca;
use App\Models\TipoEquipamento;
use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiV1Test extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function criarUsuarioAtivo(string $role = 'Admin TI', array $abilities = ['leitura']): User
    {
        $user = User::factory()->create(['password' => Hash::make('senha-teste')]);
        $user->assignRole($role);

        Sanctum::actingAs($user, $abilities);

        return $user;
    }

    private function criarEquipamento(): Equipamento
    {
        $tipo = TipoEquipamento::create(['nome' => 'Notebook']);

        return Equipamento::create([
            'patrimonio'     => 'PAT-0001',
            'tipo_id'        => $tipo->id,
            'marca'          => 'Dell',
            'modelo'         => 'Latitude 5420',
            'numero_serie'   => 'SN123',
            'status'         => 'disponivel',
            'data_aquisicao' => '2026-01-10',
            'valor_aquisicao' => 5000.00,
        ]);
    }

    // ── autenticação ──────────────────────────────────────────────────

    public function test_sem_token_retorna_401(): void
    {
        $this->criarEquipamento();

        $response = $this->getJson('/api/v1/equipamentos');

        $response->assertStatus(401)
            ->assertJson([
                'message' => 'Unauthenticated.',
            ]);
    }

    public function test_usuario_inativo_retorna_403(): void
    {
        $inativo = User::factory()->create(['ativo' => false]);
        $inativo->assignRole('Admin TI');
        Sanctum::actingAs($inativo, ['leitura']);

        $response = $this->getJson('/api/v1/me');

        $response->assertStatus(403)
            ->assertJson([
                'message' => 'Esta conta está desativada.',
            ]);
    }

    // ── me ───────────────────────────────────────────────────────────

    public function test_me_retorna_dados_do_usuario(): void
    {
        $this->criarUsuarioAtivo();

        $response = $this->getJson('/api/v1/me');

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'ativo' => true,
                ],
            ])
            ->assertJsonStructure([
                'data' => ['id', 'name', 'email', 'ativo', 'roles', 'created_at', 'updated_at'],
            ]);
    }

    // ── equipamentos ─────────────────────────────────────────────────

    public function test_listagem_equipamentos_sem_filtro(): void
    {
        $this->criarUsuarioAtivo();
        $this->criarEquipamento();

        $response = $this->getJson('/api/v1/equipamentos');

        $response->assertStatus(200)
            ->assertJsonStructure([
                'data' => [
                    '*' => ['id', 'patrimonio', 'marca', 'modelo', 'status'],
                ],
            ])
            ->assertJsonCount(1, 'data');
    }

    public function test_listagem_equipamentos_com_filtro_status(): void
    {
        $this->criarUsuarioAtivo();
        $this->criarEquipamento();
        Equipamento::create([
            'patrimonio'     => 'PAT-0002',
            'tipo_id'        => TipoEquipamento::first()->id,
            'marca'          => 'HP',
            'modelo'         => 'EliteBook',
            'status'         => 'em_uso',
            'data_aquisicao' => '2026-02-01',
        ]);

        $response = $this->getJson('/api/v1/equipamentos?status=em_uso');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    0 => ['status' => 'em_uso'],
                ],
            ]);
    }

    public function test_listagem_equipamentos_com_filtro_busca(): void
    {
        $this->criarUsuarioAtivo();
        $this->criarEquipamento();

        $response = $this->getJson('/api/v1/equipamentos?busca=Dell');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_show_equipamento_retorna_dados_completos(): void
    {
        $this->criarUsuarioAtivo();
        $equipamento = $this->criarEquipamento();

        $response = $this->getJson("/api/v1/equipamentos/{$equipamento->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'patrimonio' => 'PAT-0001',
                    'marca'      => 'Dell',
                    'modelo'     => 'Latitude 5420',
                ],
            ]);
    }

    // ── patch status ─────────────────────────────────────────────────

    public function test_patch_status_com_regras_validas(): void
    {
        $this->criarUsuarioAtivo('Admin TI', ['leitura', 'escrita']);
        $equipamento = $this->criarEquipamento();
        $usuario = User::factory()->create();

        $response = $this->patchJson("/api/v1/equipamentos/{$equipamento->id}/status", [
            'status'     => 'em_uso',
            'usuario_id' => $usuario->id,
        ]);

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'status' => 'em_uso',
                ],
            ]);
    }

    public function test_patch_status_em_uso_sem_usuario_retorna_422(): void
    {
        $this->criarUsuarioAtivo('Admin TI', ['leitura', 'escrita']);
        $equipamento = $this->criarEquipamento();

        $response = $this->patchJson("/api/v1/equipamentos/{$equipamento->id}/status", [
            'status' => 'em_uso',
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('usuario_id');
    }

    public function test_patch_status_disponivel_com_usuario_retorna_422(): void
    {
        $this->criarUsuarioAtivo('Admin TI', ['leitura', 'escrita']);
        $equipamento = $this->criarEquipamento();
        $usuario = User::factory()->create();

        $response = $this->patchJson("/api/v1/equipamentos/{$equipamento->id}/status", [
            'status'     => 'disponivel',
            'usuario_id' => $usuario->id,
        ]);

        $response->assertStatus(422)
            ->assertJsonValidationErrors('usuario_id');
    }

    // ── licencas ─────────────────────────────────────────────────────

    public function test_listagem_licencas(): void
    {
        $this->criarUsuarioAtivo();
        Licenca::create([
            'software'         => 'Adobe Photoshop',
            'versao'           => '2024',
            'tipo'             => 'perpetua',
            'chave'            => 'CHAVE-SECRETA-123',
            'quantidade_total' => 10,
            'quantidade_em_uso' => 3,
            'fornecedor'       => 'Adobe',
            'data_aquisicao'   => '2024-01-01',
            'validade'         => '2025-12-31',
        ]);

        $response = $this->getJson('/api/v1/licencas');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data')
            ->assertJson([
                'data' => [
                    0 => [
                        'software' => 'Adobe Photoshop',
                    ],
                ],
            ]);
    }

    public function test_show_licenca_nao_expõe_chave(): void
    {
        $this->criarUsuarioAtivo();
        $licenca = Licenca::create([
            'software'         => 'Adobe Photoshop',
            'versao'           => '2024',
            'tipo'             => 'perpetua',
            'chave'            => 'CHAVE-SECRETA-123',
            'quantidade_total' => 10,
            'quantidade_em_uso' => 3,
            'fornecedor'       => 'Adobe',
            'data_aquisicao'   => '2024-01-01',
            'validade'         => '2025-12-31',
        ]);

        $response = $this->getJson("/api/v1/licencas/{$licenca->id}");

        $response->assertStatus(200)
            ->assertJsonMissing(['chave' => 'CHAVE-SECRETA-123'])
            ->assertJsonStructure([
                'data' => ['id', 'software', 'versao', 'tipo', 'quantidade_total'],
            ]);
    }

    // ── chips ────────────────────────────────────────────────────────

    public function test_listagem_chips(): void
    {
        $this->criarUsuarioAtivo();
        Chip::create([
            'numero'       => '(41) 90000-0000',
            'operadora'    => 'Vivo',
            'iccid'        => '123456789',
            'status'       => 'ativo',
        ]);

        $response = $this->getJson('/api/v1/chips');

        $response->assertStatus(200)
            ->assertJsonCount(1, 'data');
    }

    public function test_show_chip(): void
    {
        $this->criarUsuarioAtivo();
        $chip = Chip::create([
            'numero'       => '(41) 90000-0000',
            'operadora'    => 'Vivo',
            'iccid'        => '123456789',
            'status'       => 'ativo',
        ]);

        $response = $this->getJson("/api/v1/chips/{$chip->id}");

        $response->assertStatus(200)
            ->assertJson([
                'data' => [
                    'numero'    => '(41) 90000-0000',
                    'operadora' => 'Vivo',
                ],
            ]);
    }

    // ── abilities ────────────────────────────────────────────────────

    public function test_sem_ability_leitura_retorna_403(): void
    {
        $this->criarUsuarioAtivo('Admin TI', ['escrita']);

        $response = $this->getJson('/api/v1/equipamentos');

        $response->assertStatus(403);
    }

    public function test_sem_ability_escrita_retorna_403_no_patch(): void
    {
        $this->criarUsuarioAtivo('Admin TI', ['leitura']);
        $equipamento = $this->criarEquipamento();

        $response = $this->patchJson("/api/v1/equipamentos/{$equipamento->id}/status", [
            'status' => 'em_uso',
            'usuario_id' => User::factory()->create()->id,
        ]);

        $response->assertStatus(403);
    }

    public function test_perfil_sem_permissao_nao_lista_ativos(): void
    {
        // RH não gere ativos de TI: token válido não basta, a policy viewAny também vale na API.
        $this->criarUsuarioAtivo('RH Principal');

        $this->getJson('/api/v1/equipamentos')->assertForbidden();
        $this->getJson('/api/v1/licencas')->assertForbidden();
        $this->getJson('/api/v1/chips')->assertForbidden();
    }
}
