<?php

namespace Tests\Feature;

use App\Models\Candidatura;
use App\Models\User;
use App\Models\Vaga;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class CandidaturaCurriculoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
        Storage::fake('local');
    }

    public function test_rh_consegue_baixar_curriculo_de_candidatura(): void
    {
        $rh   = User::factory()->create();
        $rh->assignRole('RH Principal');

        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'em_divulgacao',
            'criado_por' => $gestor->id,
        ]);

        $arquivo = UploadedFile::fake()->create('curriculo.pdf', 200, 'application/pdf');
        $path = $arquivo->store('curriculos', 'local');

        $candidatura = Candidatura::create([
            'vaga_id' => $vaga->id, 'nome' => 'João', 'email' => 'joao@example.com',
            'status' => 'recebida', 'curriculo_path' => $path,
        ]);

        // RH Principal é perfil sensível (exige 2FA) — simula o desafio já concluído
        $this->actingAs($rh)
            ->withSession(['two_factor_verified' => true])
            ->get(route('candidaturas.curriculo', $candidatura))
            ->assertOk();
    }

    public function test_colaborador_nao_pode_baixar_curriculo(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'em_divulgacao',
            'criado_por' => $gestor->id,
        ]);

        $candidatura = Candidatura::create([
            'vaga_id' => $vaga->id, 'nome' => 'João', 'email' => 'joao@example.com',
            'status' => 'recebida', 'curriculo_path' => 'curriculos/fake.pdf',
        ]);

        $this->actingAs($colaborador)
            ->get(route('candidaturas.curriculo', $candidatura))
            ->assertForbidden();
    }
}
