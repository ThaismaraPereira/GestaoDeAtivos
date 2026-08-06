<?php

namespace Tests\Feature\Auth;

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RegistrationTest extends TestCase
{
    use RefreshDatabase;

    /**
     * Cadastro público foi desativado de propósito: usuários só são criados
     * pelo Admin TI em /usuarios (ver App\Livewire\Usuarios\UsuarioForm).
     * Isso evita que qualquer pessoa crie uma conta no sistema.
     */
    public function test_registro_publico_esta_desativado(): void
    {
        $response = $this->get('/register');

        $response->assertNotFound();
    }
}
