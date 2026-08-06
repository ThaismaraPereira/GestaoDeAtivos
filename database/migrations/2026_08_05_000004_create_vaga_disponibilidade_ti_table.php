<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF08/RF09: registro da verificação de disponibilidade de equipamentos
 * e acessos feita pelo Admin TI para uma vaga aprovada — disponível de
 * imediato, ou indisponível com prazo (e opcionalmente custo estimado).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaga_disponibilidade_ti', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaga_id')->constrained('vagas')->cascadeOnDelete();
            $table->foreignId('admin_ti_id')->constrained('users');
            $table->boolean('disponivel');
            $table->unsignedSmallInteger('prazo_dias')->nullable();
            $table->decimal('custo_estimado', 10, 2)->nullable();
            $table->text('observacao')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaga_disponibilidade_ti');
    }
};
