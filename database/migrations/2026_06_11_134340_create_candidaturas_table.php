<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('candidaturas', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaga_id')->constrained('vagas')->cascadeOnDelete();
            $table->string('nome');
            $table->string('email');
            $table->string('telefone')->nullable();
            $table->string('curriculo_path')->nullable();
            $table->enum('status', [
                'recebida',
                'triagem',
                'triagem_aprovada',
                'triagem_reprovada',
                'entrevista_agendada',
                'entrevista_realizada',
                'teste_tecnico',
                'aguardando_resultado',
                'aprovado',
                'reprovado',
                'proposta_enviada',
                'proposta_aceita',
                'proposta_recusada',
                'desistencia',
                'contratado'
            ])->default('recebida');
            $table->text('observacoes')->nullable();
            $table->foreignId('responsavel_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('candidaturas');
    }
};
