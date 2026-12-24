<?php

namespace Tests\Feature\Api;

use App\Models\User;
use Database\Seeders\RolesSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ApiTokenCommandTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed(RolesSeeder::class);
    }

    public function test_comando_api_token_cria_token_para_usuario(): void
    {
        $user = User::factory()->create(['email' => 'teste-api@exemplo.com']);
        $user->assignRole('Admin TI');

        $this->artisan('api:token', [
            'email' => 'teste-api@exemplo.com',
            'nome'  => 'Token Teste',
            '--abilities' => ['leitura'],
        ])->assertSuccessful();

        // Verifica que o token foi criado no banco.
        $this->assertDatabaseHas('personal_access_tokens', [
            'tokenable_id'   => $user->id,
            'tokenable_type' => $user->getMorphClass(),
            'name'           => 'Token Teste',
        ]);
    }
}
