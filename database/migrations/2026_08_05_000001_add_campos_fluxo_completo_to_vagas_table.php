<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Alinha a tabela `vagas` ao fluxo completo de 15 status da proposta
 * validada (RF05-RF19): abertura com equipamentos/acessos solicitados,
 * aprovação com adendo, disponibilidade de TI, aprovação de custo,
 * admissão com candidato aprovado e previsão de início.
 *
 * `candidato_aprovado` na proposta é um VARCHAR solto; aqui vira uma FK
 * para `candidaturas` (candidatura_aprovada_id) porque o sistema já
 * normaliza candidatos numa tabela própria — manter os dois em sincronia
 * como texto solto seria uma fonte de divergência (viola DRY).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('vagas', function (Blueprint $table) {
            $table->json('equipamentos_solicitados')->nullable()->after('modalidade');
            $table->text('acessos_solicitados')->nullable()->after('equipamentos_solicitados');
            $table->foreignId('candidatura_aprovada_id')->nullable()->after('acessos_solicitados')
                ->constrained('candidaturas')->nullOnDelete();
            $table->date('previsao_inicio')->nullable()->after('candidatura_aprovada_id');
        });

        // MySQL (produção/dev) suporta ENUM nativo; SQLite (usado nos testes,
        // ver phpunit.xml) não entende ALTER ... MODIFY nem ENUM, então usa
        // o schema builder do Laravel, que recria a coluna de forma portável.
        // Nenhuma das duas strings tem entrada de usuário — é DDL fixo do
        // desenvolvedor, sem risco de SQL injection (STRIDE: Tampering não
        // se aplica aqui).
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vagas MODIFY status ENUM(
                'rascunho',
                'aguardando_aprovacao',
                'aprovada_com_adendo',
                'reprovada',
                'encerrada_autoridade',
                'aguardando_ti',
                'aguardando_custo',
                'aguardando_recursos',
                'em_divulgacao',
                'em_selecao',
                'aguardando_documentacao',
                'agendando_exame',
                'aguardando_inicio',
                'inicio_reagendado',
                'preenchida',
                'cancelada'
            ) NOT NULL DEFAULT 'rascunho'");
        } else {
            Schema::table('vagas', function (Blueprint $table) {
                $table->string('status', 40)->default('rascunho')->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vagas MODIFY status ENUM(
                'rascunho', 'aguardando_aprovacao', 'aprovada', 'publicada', 'em_selecao', 'encerrada', 'cancelada'
            ) NOT NULL DEFAULT 'rascunho'");
        } else {
            Schema::table('vagas', function (Blueprint $table) {
                $table->string('status', 40)->default('rascunho')->change();
            });
        }

        Schema::table('vagas', function (Blueprint $table) {
            $table->dropConstrainedForeignId('candidatura_aprovada_id');
            $table->dropColumn(['equipamentos_solicitados', 'acessos_solicitados', 'previsao_inicio']);
        });
    }
};
