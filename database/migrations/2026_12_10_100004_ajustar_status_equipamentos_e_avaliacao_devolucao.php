<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Objetivo específico (b): o equipamento devolvido no desligamento não
 * volta direto ao estoque — passa por 'aguardando_avaliacao', para o TI
 * separar desgaste natural de mau uso antes de liberá-lo.
 *
 * Por isso os dois enums deixam de ser enum e viram string: status ganha
 * 'aguardando_avaliacao' e o tipo de manutenção ganha 'avaliacao_devolucao'
 * sem exigir novo ALTER de enum a cada valor (e sem quebrar o SQLite dos
 * testes, que não tem enum nativo).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('equipamentos', function (Blueprint $table) {
            $table->string('status', 30)->default('disponivel')->change();
        });

        Schema::table('equipamento_manutencoes', function (Blueprint $table) {
            $table->string('tipo', 40)->change();
        });

        // Colunas da avaliação de devolução — só preenchidas nesse tipo.
        Schema::table('equipamento_manutencoes', function (Blueprint $table) {
            $table->string('causa', 30)->nullable();
            $table->boolean('cobrar_colaborador')->default(false);
            $table->unsignedBigInteger('colaborador_avaliado_id')->nullable();
        });

        // SQLite não aceita adicionar FK em tabela já criada; no MySQL 8 a
        // constraint real é criada aqui.
        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('equipamento_manutencoes', function (Blueprint $table) {
                $table->foreign('colaborador_avaliado_id')->references('id')->on('users')->nullOnDelete();
            });
        }
    }

    public function down(): void
    {
        // Reverte os dados antes de voltar o tipo/tipo a enum, senão os
        // valores novos não caberiam na lista do enum.
        DB::table('equipamentos')->where('status', 'aguardando_avaliacao')->update(['status' => 'disponivel']);
        DB::table('equipamento_manutencoes')->where('tipo', 'avaliacao_devolucao')->update(['tipo' => 'avaliacao_dano']);

        if (DB::getDriverName() !== 'sqlite') {
            Schema::table('equipamento_manutencoes', function (Blueprint $table) {
                $table->dropForeign(['colaborador_avaliado_id']);
            });
        }

        Schema::table('equipamento_manutencoes', function (Blueprint $table) {
            $table->dropColumn(['causa', 'cobrar_colaborador', 'colaborador_avaliado_id']);
        });

        Schema::table('equipamento_manutencoes', function (Blueprint $table) {
            $table->enum('tipo', ['manutencao_preventiva', 'manutencao_corretiva', 'avaliacao_dano', 'manutencao_concluida'])->change();
        });

        Schema::table('equipamentos', function (Blueprint $table) {
            $table->enum('status', ['disponivel', 'em_uso', 'manutencao', 'descartado'])->default('disponivel')->change();
        });
    }
};
