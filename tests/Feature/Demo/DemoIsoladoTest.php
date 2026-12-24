<?php

namespace Tests\Feature\Demo;

use App\Http\Middleware\UsarBancoDemoDoVisitante;
use App\Models\Equipamento;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

/**
 * Demo isolada: cada visitante usa uma cópia SQLite própria do modelo.
 * Não usa RefreshDatabase: o modelo é gerado em pasta temporária.
 */
class DemoIsoladoTest extends TestCase
{
    private string $pasta;

    protected function setUp(): void
    {
        parent::setUp();
        $this->pasta = sys_get_temp_dir().'/demo-teste-'.uniqid();
        config([
            'demo.isolado' => true,
            'demo.template' => $this->pasta.'/template.sqlite',
            'demo.pasta_visitantes' => $this->pasta.'/visitantes',
            'demo.max_por_ip_hora' => 100,
        ]);
        Artisan::call('demo:template');
        // Rotas da demo só são registradas com DEMO_ISOLADO ligado no boot.
        $this->app['router']->post('/demo/entrar/{perfil}', [\App\Http\Controllers\DemoController::class, 'entrar'])->middleware('web')->name('demo.entrar');
        $this->app['router']->post('/demo/recomecar', [\App\Http\Controllers\DemoController::class, 'recomecar'])->middleware('web')->name('demo.recomecar');
        $this->app['router']->getRoutes()->refreshNameLookups();
    }

    protected function tearDown(): void
    {
        foreach (glob($this->pasta.'/{,visitantes/}*', GLOB_BRACE) ?: [] as $f) {
            is_file($f) && unlink($f);
        }
        @rmdir($this->pasta.'/visitantes');
        @rmdir($this->pasta);
        parent::tearDown();
    }

    public function test_login_abre_sem_criar_copia_e_entrar_cria_copia_e_cookie(): void
    {
        $this->get('/login')->assertOk()->assertSee('Entrar na demo')->assertDontSee('type="password"', false)->assertCookieMissing('demo_id');
        $this->assertSame([], glob($this->pasta.'/visitantes/*.sqlite') ?: []);

        $resposta = $this->post('/demo/entrar/admin')->assertRedirect(route('dashboard'));
        $id = collect($resposta->headers->getCookies())->firstWhere(fn ($c) => $c->getName() === 'demo_id')?->getValue();
        $this->assertMatchesRegularExpression('/^[A-Za-z0-9]{32}$/', (string) $id);
        $this->assertFileExists(UsarBancoDemoDoVisitante::caminho($id));
    }

    public function test_robo_sem_cookie_e_redirecionado_sem_criar_copia(): void
    {
        $this->get('/.env')->assertRedirect('/login');
        $this->get('/equipamentos')->assertRedirect('/login');
        $this->assertSame([], glob($this->pasta.'/visitantes/*.sqlite') ?: []);
    }

    public function test_alteracao_de_um_visitante_nao_aparece_para_outro(): void
    {
        $a = str_repeat('a', 32);
        $b = str_repeat('b', 32);
        UsarBancoDemoDoVisitante::criarCopia($a);
        UsarBancoDemoDoVisitante::criarCopia($b);

        UsarBancoDemoDoVisitante::usar($a);
        $total = Equipamento::count();
        $this->assertGreaterThan(0, $total);
        Equipamento::query()->delete();
        $this->assertSame(0, Equipamento::count());

        UsarBancoDemoDoVisitante::usar($b);
        $this->assertSame($total, Equipamento::count());
    }

    public function test_acesso_rapido_entra_sem_2fa_e_recomecar_apaga_copia(): void
    {
        $id = str_repeat('c', 32);
        UsarBancoDemoDoVisitante::criarCopia($id);

        $this->withUnencryptedCookie('demo_id', $id)
            ->post('/demo/entrar/admin')->assertRedirect(route('dashboard'));
        $this->withUnencryptedCookie('demo_id', $id)
            ->get('/dashboard')->assertOk()->assertSee('Recomeçar demo');

        // Troca de perfil já logado, sem senha.
        $this->withUnencryptedCookie('demo_id', $id)
            ->post('/demo/entrar/colaborador')->assertRedirect(route('dashboard'));
        $this->assertSame('colaborador@exemplo.com.br', auth()->user()->email);

        $this->withUnencryptedCookie('demo_id', $id)
            ->post('/demo/recomecar')->assertRedirect(route('login'));
        $this->assertFileDoesNotExist(UsarBancoDemoDoVisitante::caminho($id));
    }

    public function test_perfil_inexistente_404(): void
    {
        $this->post('/demo/entrar/hacker')->assertNotFound();
    }

    public function test_limpar_remove_so_copias_inativas(): void
    {
        UsarBancoDemoDoVisitante::criarCopia($velho = str_repeat('d', 32));
        UsarBancoDemoDoVisitante::criarCopia($novo = str_repeat('e', 32));
        touch(UsarBancoDemoDoVisitante::caminho($velho), time() - 3 * 3600);

        Artisan::call('demo:limpar');

        $this->assertFileDoesNotExist(UsarBancoDemoDoVisitante::caminho($velho));
        $this->assertFileExists(UsarBancoDemoDoVisitante::caminho($novo));
    }
}
