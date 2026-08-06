<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF20/RF24: trilha própria e imutável do módulo de desligamento — o
 * sigilo exigido pelo módulo pede um log de auditoria dedicado, separado
 * do log genérico do sistema (logs_auditoria).
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('desligamento_audit_log', function (Blueprint $table) {
            $table->id();
            $table->foreignId('desligamento_id')->constrained('desligamentos')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->string('acao', 100);
            $table->text('detalhe')->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('desligamento_audit_log');
    }
};
