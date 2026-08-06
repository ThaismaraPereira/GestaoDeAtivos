<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/**
 * RF20: histórico completo e auditável de toda movimentação de uma vaga
 * (mudança de status automática/manual, comentário, feedback do TI,
 * reagendamento), com quem agiu e o status antes/depois. Imutável.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::create('vaga_movimentacoes', function (Blueprint $table) {
            $table->id();
            $table->foreignId('vaga_id')->constrained('vagas')->cascadeOnDelete();
            $table->foreignId('usuario_id')->nullable()->constrained('users')->nullOnDelete();
            $table->enum('tipo', ['status_auto', 'status_manual', 'comentario', 'aprovacao', 'ti_feedback', 'reagendamento']);
            $table->text('descricao');
            $table->string('status_anterior', 80)->nullable();
            $table->string('status_novo', 80)->nullable();
            $table->timestamp('created_at')->useCurrent();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('vaga_movimentacoes');
    }
};
