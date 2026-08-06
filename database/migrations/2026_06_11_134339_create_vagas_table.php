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
        Schema::create('vagas', function (Blueprint $table) {
            $table->id();
            $table->string('titulo');
            $table->string('departamento');
            $table->text('descricao');
            $table->text('requisitos')->nullable();
            $table->decimal('salario_min', 8, 2)->nullable();
            $table->decimal('salario_max', 8, 2)->nullable();
            $table->enum('tipo_contrato', ['clt', 'pj', 'estagio', 'temporario']);
            $table->enum('modalidade', ['presencial', 'remoto', 'hibrido']);
            $table->enum('status', ['rascunho', 'aguardando_aprovacao', 'aprovada', 'publicada', 'em_selecao', 'encerrada', 'cancelada'])->default('rascunho');
            $table->foreignId('criado_por')->constrained('users');
            $table->foreignId('aprovado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->date('data_abertura')->nullable();
            $table->date('data_encerramento')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('vagas');
    }
};
