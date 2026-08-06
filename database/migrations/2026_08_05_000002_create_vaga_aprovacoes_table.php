<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF06/RF07/RF10: registro imutável de cada decisão sobre uma vaga —
 * aprovação (com ou sem adendo), reprovação, aprovação de custo ou
 * encerramento pela Autoridade. Sem UPDATE/DELETE (só INSERT), igual ao
 * padrão já usado em logs_auditoria.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaga_aprovacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaga_id')->constrained('vagas')->cascadeOnDelete();
            $table->foreignId('aprovador_id')->constrained('users');
            $table->enum('tipo', ['aprovacao_vaga', 'aprovacao_custo', 'encerramento_autoridade']);
            $table->enum('decisao', ['aprovado', 'reprovado', 'aprovado_com_adendo', 'encerrado']);
            $table->text('adendo')->nullable();
            $table->text('justificativa')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaga_aprovacoes');
    }
};
