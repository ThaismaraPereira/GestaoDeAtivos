<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Fidelidade e cancelamento de chips (Módulo 1): permite saber, na hora de
 * cancelar uma linha, se ainda há fidelidade vigente e quanto custaria a
 * multa — informação que hoje só existe no contrato com a operadora.
 *
 * Colunas nullable de propósito: chips antigos/avulsos não têm contrato
 * cadastrado e continuam válidos (situação "livre_para_cancelar").
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('chips', function (Blueprint $table) {
            $table->date('contrato_inicio')->nullable()->after('data_ativacao');
            $table->date('fidelidade_ate')->nullable()->after('contrato_inicio');
            $table->decimal('multa_cancelamento', 10, 2)->nullable()->after('fidelidade_ate');
        });
    }

    public function down(): void
    {
        Schema::table('chips', function (Blueprint $table) {
            $table->dropColumn(['contrato_inicio', 'fidelidade_ate', 'multa_cancelamento']);
        });
    }
};
