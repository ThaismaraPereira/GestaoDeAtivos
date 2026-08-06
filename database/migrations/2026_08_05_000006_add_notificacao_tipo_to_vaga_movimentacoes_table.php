<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RF16: o scheduler precisa marcar a vaga como "RH já notificado hoje" pra
 * não duplicar o aviso de previsão de início — acrescenta o tipo de
 * movimentação correspondente ao enum existente.
 */
return new class extends Migration
{
    public function up(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vaga_movimentacoes MODIFY tipo ENUM('status_auto', 'status_manual', 'comentario', 'aprovacao', 'ti_feedback', 'reagendamento', 'notificacao_previsao_inicio') NOT NULL");
        } else {
            Schema::table('vaga_movimentacoes', function (Blueprint $table) {
                $table->string('tipo', 40)->change();
            });
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE vaga_movimentacoes MODIFY tipo ENUM('status_auto', 'status_manual', 'comentario', 'aprovacao', 'ti_feedback', 'reagendamento') NOT NULL");
        } else {
            Schema::table('vaga_movimentacoes', function (Blueprint $table) {
                $table->string('tipo', 40)->change();
            });
        }
    }
};
