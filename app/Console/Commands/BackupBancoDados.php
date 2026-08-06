<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;

/**
 * RNF06: gera um backup diário do banco de dados e remove backups além da
 * retenção configurada.
 *
 * O dump é feito em SQL puro via PDO/Eloquent, sem depender do binário
 * `mysqldump` (exec/shell_exec) — muitas hospedagens compartilhadas, como
 * a Hostinger, desabilitam chamadas de shell a partir do PHP-FPM por
 * segurança, o que quebraria uma abordagem baseada em `mysqldump`. Como
 * bônus, evita passar a senha do banco como argumento de linha de comando
 * (visível em `ps aux` durante a execução — STRIDE: exposição de
 * informação).
 */
class BackupBancoDados extends Command
{
    protected $signature = 'backup:banco-dados {--retencao-dias=30}';

    protected $description = 'Gera um backup diário do banco de dados (RNF06) e remove backups além da retenção configurada';

    private const DRIVERS_COM_DDL = ['mysql', 'mariadb'];

    public function handle(): int
    {
        $disk = Storage::disk('local');
        $pasta = 'backups';
        $arquivo = "{$pasta}/backup-" . now()->format('Y-m-d_His') . '.sql';

        $sql = $this->gerarDump();
        $disk->put($arquivo, $sql);

        $this->info("Backup gerado: {$arquivo} (" . number_format(strlen($sql) / 1024, 1) . ' KB).');

        $removidos = $this->removerBackupsAntigos($disk, $pasta, (int) $this->option('retencao-dias'));
        if ($removidos > 0) {
            $this->info("Backups antigos removidos: {$removidos}.");
        }

        return self::SUCCESS;
    }

    private function gerarDump(): string
    {
        $driver = DB::getDriverName();
        $tabelas = $this->listarTabelas($driver);

        $sql = '-- Backup gerado automaticamente em ' . now()->toDateTimeString() . " (RNF06)\n";
        $sql .= "SET FOREIGN_KEY_CHECKS=0;\n\n";

        foreach ($tabelas as $tabela) {
            $sql .= $this->dumpEstrutura($tabela, $driver);
            $sql .= $this->dumpDados($tabela);
        }

        $sql .= "SET FOREIGN_KEY_CHECKS=1;\n";

        return $sql;
    }

    private function listarTabelas(string $driver): array
    {
        if (in_array($driver, self::DRIVERS_COM_DDL, true)) {
            return collect(DB::select('SHOW TABLES'))
                ->map(fn ($linha) => array_values((array) $linha)[0])
                ->all();
        }

        // SQLite — usado nos testes automatizados, não em produção.
        return collect(DB::select("SELECT name FROM sqlite_master WHERE type = 'table' AND name NOT LIKE 'sqlite_%'"))
            ->pluck('name')
            ->all();
    }

    private function dumpEstrutura(string $tabela, string $driver): string
    {
        if (! in_array($driver, self::DRIVERS_COM_DDL, true)) {
            return '';
        }

        $create = DB::select("SHOW CREATE TABLE `{$tabela}`");
        $ddl = $create[0]->{'Create Table'} ?? null;

        return $ddl ? "DROP TABLE IF EXISTS `{$tabela}`;\n{$ddl};\n\n" : '';
    }

    private function dumpDados(string $tabela): string
    {
        $linhas = DB::table($tabela)->get();

        if ($linhas->isEmpty()) {
            return '';
        }

        $sql = '';
        foreach ($linhas as $linha) {
            $valores = collect((array) $linha)->map(fn ($valor) => $this->formatarValor($valor))->implode(', ');
            $sql .= "INSERT INTO `{$tabela}` VALUES ({$valores});\n";
        }

        return $sql . "\n";
    }

    private function formatarValor(mixed $valor): string
    {
        if ($valor === null) {
            return 'NULL';
        }

        if (is_int($valor) || is_float($valor)) {
            return (string) $valor;
        }

        return "'" . str_replace("'", "''", (string) $valor) . "'";
    }

    private function removerBackupsAntigos($disk, string $pasta, int $dias): int
    {
        $limite = now()->subDays($dias)->timestamp;
        $removidos = 0;

        foreach ($disk->files($pasta) as $arquivo) {
            if ($disk->lastModified($arquivo) < $limite) {
                $disk->delete($arquivo);
                $removidos++;
            }
        }

        return $removidos;
    }
}
