<?php

namespace Tests\Feature;

use App\Livewire\Ativos\EquipamentoForm;
use App\Models\Licenca;
use App\Models\LogAuditoria;
use App\Models\TipoEquipamento;
use App\Models\User;
use App\Services\AuditLogService;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Notification;
use Livewire\Livewire;
use Livewire\Volt\Volt;
use Tests\TestCase;

/**
 * Testes de regressão da auditoria de segurança (dez/2026). Cada teste
 * reproduz uma falha encontrada; todos falhavam antes da correção.
 */
class AuditoriaSegurancaTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    private function adminSemSegundoFator(): User
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $this->actingAs($admin)->withSession(['two_factor_verified' => false]);

        return $admin;
    }

    /** Falha 1: código 2FA de 6 dígitos aceitava tentativas ilimitadas (força bruta). */
    public function test_desafio_2fa_bloqueia_apos_5_tentativas_erradas(): void
    {
        $admin = $this->adminSemSegundoFator();
        Cache::put("2fa_code_{$admin->id}", '123456', now()->addMinutes(10));

        $componente = Volt::test('pages.auth.two-factor-challenge');
        foreach (range(1, 5) as $i) {
            $componente->set('codigo', '00000' . $i)->call('verificar')->assertHasErrors('codigo');
        }

        // Mesmo com o código certo, a 6ª tentativa deve ser recusada e o código invalidado.
        $componente->set('codigo', '123456')->call('verificar')->assertHasErrors('codigo');
        $this->assertNotTrue(session('two_factor_verified'));
        $this->assertNull(Cache::get("2fa_code_{$admin->id}"));
    }

    /** Falha 2: "reenviar código" podia ser chamado sem limite (spam de e-mail). */
    public function test_reenvio_do_codigo_2fa_tem_limite(): void
    {
        Notification::fake();
        $admin = $this->adminSemSegundoFator();

        $componente = Volt::test('pages.auth.two-factor-challenge');
        foreach (range(1, 10) as $i) {
            $componente->call('reenviar');
        }

        Notification::assertSentToTimes($admin, \App\Notifications\TwoFactorCodeNotification::class, 3);
    }

    /** Falha 3: conta desativada (desligamento) mantinha a sessão aberta e seguia usando o sistema. */
    public function test_usuario_desativado_perde_a_sessao_ja_aberta(): void
    {
        $colaborador = User::factory()->create();
        $colaborador->assignRole('Colaborador');

        $this->actingAs($colaborador)->get('/dashboard')->assertOk();

        $colaborador->update(['ativo' => false]);

        $this->get('/dashboard')->assertRedirect(route('login'));
        $this->assertGuest();
    }

    /** Falha 4: equipamento "em uso" sem colaborador (e "disponível" com colaborador) era aceito. */
    public function test_status_do_equipamento_e_coerente_com_o_colaborador(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $tipo = TipoEquipamento::create(['nome' => 'Notebook', 'ativo' => true]);

        Livewire::actingAs($admin)->test(EquipamentoForm::class)
            ->set('patrimonio', 'PAT-1')->set('tipo_id', $tipo->id)
            ->set('marca', 'Dell')->set('modelo', 'Latitude')
            ->set('data_aquisicao', '2026-01-10')
            ->set('status', 'em_uso')->set('usuario_id', null)
            ->call('salvar')
            ->assertHasErrors('usuario_id');

        Livewire::actingAs($admin)->test(EquipamentoForm::class)
            ->set('patrimonio', 'PAT-2')->set('tipo_id', $tipo->id)
            ->set('marca', 'Dell')->set('modelo', 'Latitude')
            ->set('data_aquisicao', '2026-01-10')
            ->set('status', 'disponivel')->set('usuario_id', $admin->id)
            ->call('salvar')
            ->assertHasErrors('usuario_id');
    }

    /** Falha 5: chave de licença ficava em texto puro no banco e copiada no log de auditoria. */
    public function test_chave_de_licenca_cifrada_no_banco_e_fora_do_log(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('Admin TI');
        $this->actingAs($admin);

        $licenca = AuditLogService::criar(Licenca::class, [
            'software' => 'Office', 'tipo' => 'assinatura',
            'chave' => 'XXXX-SEGREDO-1234', 'quantidade_total' => 10,
        ]);

        $bruto = DB::table('licencas')->where('id', $licenca->id)->value('chave');
        $this->assertNotSame('XXXX-SEGREDO-1234', $bruto);
        $this->assertSame('XXXX-SEGREDO-1234', $licenca->fresh()->chave);

        $log = LogAuditoria::where('entidade', 'Licenca')->latest('id')->first();
        $this->assertStringNotContainsString('SEGREDO', json_encode($log->dados_depois));
    }
}
