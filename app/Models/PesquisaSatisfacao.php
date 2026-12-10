<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

/**
 * Resposta da pesquisa de satisfação (Likert 1 a 5). Registros imutáveis:
 * uma vez enviada, a resposta não é editada — evita manipulação posterior
 * dos indicadores (objetivo específico c, metodologia 4.b.iii).
 */
class PesquisaSatisfacao extends Model
{
    protected $table = 'pesquisas_satisfacao';

    /** Perguntas da pesquisa, na ordem em que aparecem no formulário. */
    public const PERGUNTAS = [
        'facilidade_navegacao' => 'Facilidade de navegação',
        'eficiencia' => 'Eficiência nas tarefas do dia a dia',
        'satisfacao_geral' => 'Satisfação geral com o sistema',
        'acessibilidade' => 'Acessibilidade (teclado, leitores de tela, contraste)',
    ];

    /** Intervalo mínimo entre duas respostas do mesmo usuário. */
    public const DIAS_ENTRE_RESPOSTAS = 30;

    protected $fillable = [
        'usuario_id',
        'facilidade_navegacao',
        'eficiencia',
        'satisfacao_geral',
        'acessibilidade',
        'comentario',
    ];

    protected $casts = [
        'facilidade_navegacao' => 'integer',
        'eficiencia' => 'integer',
        'satisfacao_geral' => 'integer',
        'acessibilidade' => 'integer',
    ];

    public function usuario(): BelongsTo
    {
        return $this->belongsTo(User::class, 'usuario_id');
    }

    /** Respostas do usuário dentro da janela de bloqueio (últimos 30 dias). */
    public function scopeRecentesDoUsuario(Builder $query, int $usuarioId): Builder
    {
        return $query->where('usuario_id', $usuarioId)
            ->where('created_at', '>=', now()->subDays(self::DIAS_ENTRE_RESPOSTAS));
    }

    /** Próxima data em que o usuário poderá responder de novo (null = pode agora). */
    public static function proximaRespostaPermitida(User $usuario): ?\Illuminate\Support\Carbon
    {
        $ultima = static::where('usuario_id', $usuario->id)->latest('created_at')->first();

        if (! $ultima) {
            return null;
        }

        $liberadaEm = $ultima->created_at->copy()->addDays(self::DIAS_ENTRE_RESPOSTAS);

        return $liberadaEm->isFuture() ? $liberadaEm : null;
    }
}
