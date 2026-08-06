<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF01: histórico estruturado de manutenções e avaliação de danos de cada
 * equipamento — vai além do campo `status` simples, que só mostra o
 * estado atual sem preservar o histórico de ocorrências.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamento_manutencoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->cascadeOnDelete();
            $table->foreignId('registrado_por')->constrained('users');
            $table->enum('tipo', ['manutencao_preventiva', 'manutencao_corretiva', 'avaliacao_dano', 'manutencao_concluida']);
            $table->text('descricao');
            $table->enum('gravidade_dano', ['leve', 'moderado', 'grave'])->nullable();
            $table->decimal('custo', 10, 2)->nullable();
            $table->date('data_ocorrencia');
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamento_manutencoes');
    }
};
