<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pivô de atribuições de licença: rastreia qual equipamento ou usuário
 * está usando cada assento. quantidade_em_uso em licencas é calculada
 * a partir daqui (coluna mantida para compatibilidade).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('licenca_atribuicoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('licenca_id')->constrained('licencas')->cascadeOnDelete();
            $table->foreignId('equipamento_id')->nullable()->constrained('equipamentos')->nullOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('atribuida_em');
            $table->timestamp('liberada_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('licenca_atribuicoes');
    }
};
