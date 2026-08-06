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
        Schema::create('desligamentos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users');
            $table->foreignId('solicitado_por')->constrained('users');
            $table->enum('motivo', ['demissao', 'pedido_demissao', 'fim_contrato', 'aposentadoria', 'outro']);
            $table->text('motivo_detalhe')->nullable();
            $table->date('data_desligamento');
            $table->enum('status', ['iniciado', 'em_processamento', 'pendente_ti', 'pendente_rh', 'concluido', 'cancelado'])->default('iniciado');
            $table->boolean('sigilo')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('desligamentos');
    }
};
