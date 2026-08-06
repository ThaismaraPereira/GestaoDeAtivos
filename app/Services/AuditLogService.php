<?php

namespace App\Services;

use App\Models\LogAuditoria;
use Illuminate\Database\Eloquent\Model;

class AuditLogService
{
    public static function registrar(
        string $acao,
        Model $entidade,
        ?array $dadosAntes = null,
        ?array $dadosDepois = null
    ): void {
        LogAuditoria::create([
            'usuario_id' => auth()->id(),
            'acao' => $acao,
            'entidade' => class_basename($entidade),
            'entidade_id' => $entidade->getKey(),
            'dados_antes' => $dadosAntes,
            'dados_depois' => $dadosDepois,
            'ip' => request()->ip(),
            'user_agent' => request()->userAgent(),
        ]);
    }

    /**
     * Cria um registro e grava o log de auditoria correspondente numa só
     * chamada — evita repetir "criar + registrar(criar, null, dados)" em
     * cada componente Livewire (DRY).
     */
    public static function criar(string $modelClass, array $dados, string $acao = 'criar'): Model
    {
        $entidade = $modelClass::create($dados);

        self::registrar($acao, $entidade, null, $entidade->toArray());

        return $entidade;
    }

    /**
     * Atualiza um model e grava o log de auditoria com o diff antes/depois
     * numa só chamada — evita repetir "toArray + update + fresh + registrar"
     * em cada componente Livewire (DRY).
     */
    public static function atualizar(Model $entidade, array $dados, string $acao = 'atualizar'): Model
    {
        $antes = $entidade->toArray();
        $entidade->update($dados);
        $depois = $entidade->fresh();

        self::registrar($acao, $entidade, $antes, $depois->toArray());

        return $depois;
    }

    /**
     * Exclui um model e grava o log de auditoria com os dados que existiam
     * antes da exclusão (única evidência que resta do registro).
     */
    public static function excluir(Model $entidade, string $acao = 'deletar'): void
    {
        $antes = $entidade->toArray();
        $entidade->delete();

        self::registrar($acao, $entidade, $antes, null);
    }
}