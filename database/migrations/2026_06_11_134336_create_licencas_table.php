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
        Schema::create('licencas', function (Blueprint $table) {
            $table->id();
            $table->string('software');
            $table->string('versao')->nullable();
            $table->enum('tipo', ['perpetua', 'assinatura', 'por_usuario', 'por_dispositivo']);
            $table->string('chave')->nullable();
            $table->integer('quantidade_total');
            $table->integer('quantidade_em_uso')->default(0);
            $table->string('fornecedor')->nullable();
            $table->date('data_aquisicao')->nullable();
            $table->date('validade')->nullable();
            $table->decimal('valor', 10, 2)->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('licencas');
    }
};
