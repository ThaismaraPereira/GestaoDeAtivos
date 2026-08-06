<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RNF03 exige 2FA obrigatório para perfis sensíveis — não é opcional
 * (ver Proposta_Validacao.pdf). Para reduzir a fricção de digitar o
 * código a cada login sem abrir mão da exigência, guardamos aqui um
 * hash de token por dispositivo/navegador que, combinado com o cookie
 * assinado enviado ao usuário, permite pular o desafio por um período
 * limitado (30 dias) — o 2FA continua obrigatório, só não é repetido
 * em todo login no mesmo navegador já verificado.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('dispositivos_confiaveis', function (Blueprint $table) {
            $table->id();
            $table->foreignId('usuario_id')->constrained('users')->cascadeOnDelete();
            $table->string('token_hash', 64)->unique();
            $table->string('user_agent')->nullable();
            $table->string('ip', 45)->nullable();
            $table->timestamp('expira_em');
            $table->timestamp('ultimo_uso_em')->nullable();
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('dispositivos_confiaveis');
    }
};
