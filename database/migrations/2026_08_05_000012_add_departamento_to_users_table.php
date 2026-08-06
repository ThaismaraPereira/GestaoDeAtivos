<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * Departamento do usuário — usado para agrupar o dashboard de equipamentos
 * por área (Equipamento não tem departamento próprio: herda do usuário
 * responsável via usuario_id; equipamentos em estoque, sem usuário, ficam
 * sem departamento).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->string('departamento')->nullable()->after('email');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn('departamento');
        });
    }
};
