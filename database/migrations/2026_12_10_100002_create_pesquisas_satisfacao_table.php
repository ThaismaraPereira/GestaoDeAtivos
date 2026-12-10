<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Pesquisa de satisfação (escala Likert 1 a 5) — objetivo específico (c) da
 * proposta: medir a percepção dos usuários sobre o sistema. Uma linha por
 * resposta; o limite de uma resposta a cada 30 dias é regra de aplicação
 * (App\Livewire\Satisfacao\PesquisaSatisfacaoForm), não restrição de banco,
 * porque depende da data da última resposta do usuário.
 *
 * tinyint unsigned evita enum novo e funciona igual em MySQL 8 e SQLite.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pesquisas_satisfacao', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->unsignedTinyInteger('facilidade_navegacao');
            $table->unsignedTinyInteger('eficiencia');
            $table->unsignedTinyInteger('satisfacao_geral');
            $table->unsignedTinyInteger('acessibilidade');
            $table->text('comentario')->nullable();
            $table->timestamps();

            $table->index(['usuario_id', 'created_at']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pesquisas_satisfacao');
    }
};
