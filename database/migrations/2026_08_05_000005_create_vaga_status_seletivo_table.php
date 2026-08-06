<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RF19: etapas seletivas intermediárias (Triagem, Entrevista, Proposta...)
 * cadastráveis pelo RH — não é mais uma lista fixa em código. Junto,
 * converte candidaturas.status de ENUM fixo para string livre, já que o
 * valor agora pode ser o nome de uma etapa dinâmica cadastrada aqui.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaga_status_seletivo', function (Blueprint $table) {
            $table->id();
            $table->string('nome', 80);
            $table->unsignedSmallInteger('ordem')->default(0);
            $table->boolean('automatico')->default(false);
            $table->boolean('ativo')->default(true);
            $table->timestamps();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE candidaturas MODIFY status VARCHAR(80) NOT NULL DEFAULT \'recebida\'');
        } else {
            Schema::table('candidaturas', function (Blueprint $table) {
                $table->string('status', 80)->default('recebida')->change();
            });
        }
    }

    public function down(): void
    {
        Schema::dropIfExists('vaga_status_seletivo');
    }
};
