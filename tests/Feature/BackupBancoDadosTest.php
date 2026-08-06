<?php

namespace Tests\Feature;

use App\Console\Commands\BackupBancoDados;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

/** RNF06: backup automático diário do banco de dados. */
class BackupBancoDadosTest extends TestCase
{
    use RefreshDatabase;

    public function test_comando_gera_arquivo_de_backup_com_dados_das_tabelas(): void
    {
        Storage::fake('local');

        $usuario = User::factory()->create(['name' => 'Usuário de Teste']);

        $this->artisan(BackupBancoDados::class)->assertSuccessful();

        $arquivos = Storage::disk('local')->files('backups');
        $this->assertCount(1, $arquivos);
        $this->assertStringEndsWith('.sql', $arquivos[0]);

        $conteudo = Storage::disk('local')->get($arquivos[0]);
        $this->assertStringContainsString('INSERT INTO `users`', $conteudo);
        $this->assertStringContainsString($usuario->email, $conteudo);
    }

    public function test_comando_remove_backups_mais_antigos_que_a_retencao(): void
    {
        Storage::fake('local');
        $disk = Storage::disk('local');

        $disk->put('backups/backup-antigo.sql', '-- backup antigo');
        touch($disk->path('backups/backup-antigo.sql'), now()->subDays(40)->timestamp);

        $this->artisan(BackupBancoDados::class, ['--retencao-dias' => 30])->assertSuccessful();

        $arquivos = $disk->files('backups');
        $this->assertNotContains('backups/backup-antigo.sql', $arquivos);
        // O backup recém-gerado por este comando deve continuar lá.
        $this->assertCount(1, $arquivos);
    }
}
