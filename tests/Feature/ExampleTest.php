<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ExampleTest extends TestCase
{
    use RefreshDatabase;

    /**
     * A raiz agora é a tela de login: visitante é redirecionado para /login.
     */
    public function test_a_raiz_redireciona_visitante_para_o_login(): void
    {
        $response = $this->get('/');

        $response->assertRedirect(route('login'));
    }

    /**
     * Usuário já autenticado que acessa a raiz vai direto para o dashboard,
     * sem passar pela tela de login de novo.
     */
    public function test_a_raiz_redireciona_usuario_autenticado_para_o_dashboard(): void
    {
        $this->actingAs(User::factory()->create());

        $response = $this->get('/');

        $response->assertRedirect(route('dashboard'));
    }
}
