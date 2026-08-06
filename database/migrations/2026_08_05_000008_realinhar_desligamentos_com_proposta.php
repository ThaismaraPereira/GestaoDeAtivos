<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * RF21-RF23: alinha o schema de "desligamentos" à proposta aprovada —
 * nomes de coluna (colaborador_id/gestor_solicitante_id), campos de
 * roteamento por conflito de interesse (rh_designado_id/ti_designado_id),
 * agendamento de revogação (acesso_bloqueado_em) e o status-machine da
 * proposta (pendente, aprovado, cancelado, executado).
 */
return new class extends Migration
{
    public function up(): void
    {
        // Normaliza valores antigos de status antes de estreitar o enum,
        // pra não quebrar linhas que já existam no ambiente de desenvolvimento.
        $mapaStatus = [
            'iniciado' => 'pendente',
            'em_processamento' => 'pendente',
            'pendente_ti' => 'aprovado',
            'pendente_rh' => 'aprovado',
            'concluido' => 'executado',
        ];
        foreach ($mapaStatus as $antigo => $novo) {
            DB::table('desligamentos')->where('status', $antigo)->update(['status' => $novo]);
        }

        Schema::table('desligamentos', function (Blueprint $table) {
            $table->renameColumn('usuario_id', 'colaborador_id');
            $table->renameColumn('solicitado_por', 'gestor_solicitante_id');
        });

        Schema::table('desligamentos', function (Blueprint $table) {
            $table->foreignId('rh_designado_id')->nullable()->after('gestor_solicitante_id')->constrained('users')->nullOnDelete();
            $table->foreignId('ti_designado_id')->nullable()->after('rh_designado_id')->constrained('users')->nullOnDelete();
            $table->timestamp('acesso_bloqueado_em')->nullable()->after('data_desligamento');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE desligamentos MODIFY status ENUM('pendente', 'aprovado', 'cancelado', 'executado') NOT NULL DEFAULT 'pendente'");
        } else {
            Schema::table('desligamentos', function (Blueprint $table) {
                $table->string('status', 20)->default('pendente')->change();
            });
        }
    }

    public function down(): void
    {
        Schema::table('desligamentos', function (Blueprint $table) {
            $table->dropConstrainedForeignId('rh_designado_id');
            $table->dropConstrainedForeignId('ti_designado_id');
            $table->dropColumn('acesso_bloqueado_em');
        });

        Schema::table('desligamentos', function (Blueprint $table) {
            $table->renameColumn('colaborador_id', 'usuario_id');
            $table->renameColumn('gestor_solicitante_id', 'solicitado_por');
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement("ALTER TABLE desligamentos MODIFY status ENUM('iniciado', 'em_processamento', 'pendente_ti', 'pendente_rh', 'concluido', 'cancelado') NOT NULL DEFAULT 'iniciado'");
        } else {
            Schema::table('desligamentos', function (Blueprint $table) {
                $table->string('status', 20)->default('iniciado')->change();
            });
        }
    }
};
