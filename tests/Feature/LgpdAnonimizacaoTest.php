<?php

namespace Tests\Feature;

use App\Models\Candidatura;
use App\Models\User;
use App\Models\Vaga;
use App\Services\LgpdAnonimizacaoService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class LgpdAnonimizacaoTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
        Storage::fake('local');
    }

    private function criarCandidatura(array $overrides = []): Candidatura
    {
        $gestor = User::factory()->create();
        $gestor->assignRole('Gestor');

        $vaga = Vaga::create([
            'titulo' => 'Analista', 'departamento' => 'TI', 'descricao' => 'desc',
            'tipo_contrato' => 'clt', 'modalidade' => 'remoto', 'status' => 'em_divulgacao',
            'criado_por' => $gestor->id,
        ]);

        $arquivo = UploadedFile::fake()->create('curriculo.pdf', 100, 'application/pdf');
        $path = $arquivo->store('curriculos', 'local');

        return Candidatura::create(array_merge([
            'vaga_id' => $vaga->id, 'nome' => 'Maria Teste', 'email' => 'maria@example.com',
            'telefone' => '11999999999', 'status' => 'reprovado', 'curriculo_path' => $path,
        ], $overrides));
    }

    /**
     * updated_at não é mass-assignable (não está em $fillable — proteção
     * contra tampering), então ->update(['updated_at' => ...]) na instância
     * é ignorado silenciosamente. Para simular um registro antigo em teste,
     * atualiza direto via query builder, que não passa pelo guard do Eloquent.
     */
    private function backdatar(Candidatura $candidatura, int $meses): void
    {
        Candidatura::where('id', $candidatura->id)->update(['updated_at' => now()->subMonths($meses)]);
    }

    public function test_servico_anonimiza_dados_e_remove_curriculo(): void
    {
        $candidatura = $this->criarCandidatura();
        $caminhoOriginal = $candidatura->curriculo_path;

        LgpdAnonimizacaoService::anonimizarCandidatura($candidatura, 'teste');

        $candidatura->refresh();

        $this->assertSame('Candidato anonimizado', $candidatura->nome);
        $this->assertNull($candidatura->telefone);
        $this->assertNull($candidatura->curriculo_path);
        Storage::disk('local')->assertMissing($caminhoOriginal);

        $this->assertDatabaseHas('logs_auditoria', [
            'entidade' => 'Candidatura',
            'acao'     => 'anonimizar:teste',
        ]);
    }

    public function test_comando_anonimiza_apenas_candidaturas_encerradas_e_antigas(): void
    {
        $antiga = $this->criarCandidatura(['status' => 'reprovado']);
        $this->backdatar($antiga, 13);

        $recente = $this->criarCandidatura(['status' => 'reprovado', 'email' => 'recente@example.com']);

        $emAndamento = $this->criarCandidatura(['status' => 'entrevista_agendada', 'email' => 'ativo@example.com']);
        $this->backdatar($emAndamento, 13);

        $this->artisan('lgpd:anonimizar-candidaturas')->assertSuccessful();

        $this->assertSame('Candidato anonimizado', $antiga->fresh()->nome);
        $this->assertSame('Maria Teste', $recente->fresh()->nome);
        $this->assertSame('Maria Teste', $emAndamento->fresh()->nome);
    }

    public function test_rh_secundario_nao_pode_anonimizar(): void
    {
        $rhSecundario = User::factory()->create();
        $rhSecundario->assignRole('RH Secundário');

        $candidatura = $this->criarCandidatura();

        $this->assertTrue($rhSecundario->cannot('anonimizar', $candidatura));
    }
}
