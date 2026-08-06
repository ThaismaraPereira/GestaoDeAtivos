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
        Schema::create('equipamentos', function (Blueprint $table) {
            $table->id();
            $table->string('patrimonio')->unique();
            $table->foreignId('tipo_id')->constrained('tipos_equipamento');
            $table->string('marca');
            $table->string('modelo');
            $table->string('numero_serie')->nullable();
            $table->enum('status', ['disponivel', 'em_uso', 'manutencao', 'descartado'])->default('disponivel');
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->date('data_aquisicao');
            $table->decimal('valor_aquisicao', 10, 2)->nullable();
            $table->date('garantia_ate')->nullable();
            $table->text('observacoes')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('equipamentos');
    }
};
