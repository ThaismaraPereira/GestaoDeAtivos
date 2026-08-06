<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF18: cada movimentação de vaga permite selecionar quem recebe a
 * notificação (gestor e RH pré-selecionados, ajustável pelo RH/DP) — esta
 * tabela registra os destinatários escolhidos por movimentação, o canal
 * usado e se já foi lida (painel).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaga_notificacoes_envolvidos', function (Blueprint $table) {
            $table->id();
            $table->foreignId('movimentacao_id')->constrained('vaga_movimentacoes')->cascadeOnDelete();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->enum('canal', ['email', 'painel'])->default('painel');
            $table->boolean('lido')->default(false);
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaga_notificacoes_envolvidos');
    }
};
