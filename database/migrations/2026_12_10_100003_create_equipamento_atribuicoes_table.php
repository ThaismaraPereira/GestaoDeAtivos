<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Objetivo específico (b): histórico de uso por colaborador — quem usou
 * cada equipamento e por quanto tempo. Permite distinguir desgaste
 * natural de mau uso quando o ativo é devolvido no desligamento.
 *
 * Cada troca de responsável fecha a linha aberta (fim preenchido) e abre
 * uma nova — a linha é um período contínuo de posse, não um log genérico.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('equipamento_atribuicoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('equipamento_id')->constrained('equipamentos')->cascadeOnDelete();
            // nullOnDelete: a trilha de uso sobrevive à exclusão do usuário (LGPD: histórico do ativo).
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->dateTime('inicio');
            $table->dateTime('fim')->nullable();
            $table->foreignId('registrado_por')->nullable()->constrained('users')->nullOnDelete();
            $table->string('motivo')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('equipamento_atribuicoes');
    }
};
