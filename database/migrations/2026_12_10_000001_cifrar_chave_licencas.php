<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Crypt;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

/**
 * Chave de licença passa a ser cifrada (cast "encrypted" em Licenca).
 * O valor cifrado é maior que 255 caracteres, por isso a coluna vira text,
 * e as chaves já gravadas em texto puro são cifradas aqui.
 */
return new class extends Migration
{
    public function up(): void
    {
        Schema::table('licencas', function (Blueprint $table) {
            $table->text('chave')->nullable()->change();
        });

        DB::table('licencas')->whereNotNull('chave')->orderBy('id')->each(function ($linha) {
            DB::table('licencas')->where('id', $linha->id)->update(['chave' => Crypt::encryptString($linha->chave)]);
        });
    }

    public function down(): void
    {
        DB::table('licencas')->whereNotNull('chave')->orderBy('id')->each(function ($linha) {
            DB::table('licencas')->where('id', $linha->id)->update(['chave' => Crypt::decryptString($linha->chave)]);
        });

        Schema::table('licencas', function (Blueprint $table) {
            $table->string('chave')->nullable()->change();
        });
    }
};
