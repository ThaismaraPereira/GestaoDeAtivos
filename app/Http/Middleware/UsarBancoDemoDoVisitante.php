<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Symfony\Component\HttpFoundation\Response;

/**
 * Demo isolada: troca a conexão padrão para o SQLite do visitante antes de
 * qualquer acesso ao banco (middleware global, roda depois do TrustProxies e
 * antes da sessão e do route model binding). O cookie "demo_id" é aleatório
 * (32 caracteres) e não criptografado; sem ele, ou com o arquivo já expirado,
 * só a tela de login abre e a cópia nova nasce no "Entrar na demo", limitada por IP.
 */
class UsarBancoDemoDoVisitante
{
    public const COOKIE = 'demo_id';

    public function handle(Request $request, Closure $next): Response
    {
        if (! config('demo.isolado') || $request->is('up', 'api/*')) {
            return $next($request);
        }

        $id = (string) $request->cookies->get(self::COOKIE, '');
        $novo = false;

        if (! preg_match('/^[A-Za-z0-9]{32}$/', $id) || ! is_file(self::caminho($id))) {
            // Cópia só nasce no clique em "Entrar na demo" (intenção humana): robôs
            // varrendo /.env, /wp-login etc. não geram bancos.
            if (! ($request->isMethod('POST') && $request->is('demo/entrar/*'))) {
                if ($request->isMethod('GET') && $request->is('login')) {
                    self::usarModeloSomenteLeitura();

                    return $next($request);
                }

                return redirect('/login');
            }

            $chave = 'demo-criar:'.$request->ip();
            if (RateLimiter::tooManyAttempts($chave, config('demo.max_por_ip_hora'))) {
                abort(429, 'Limite de demonstrações atingido. Tente novamente mais tarde.');
            }
            RateLimiter::hit($chave, 3600);

            $id = Str::random(32);
            self::criarCopia($id);
            $novo = true;
        }

        self::usar($id);

        $response = $next($request);

        if ($novo) {
            $response->headers->setCookie(Cookie::make(self::COOKIE, $id, config('demo.ttl_minutos'), secure: $request->isSecure(), httpOnly: true, sameSite: 'lax'));
        }

        return $response;
    }

    public static function caminho(string $id): string
    {
        return config('demo.pasta_visitantes').'/'.$id.'.sqlite';
    }

    public static function criarCopia(string $id): void
    {
        $pasta = config('demo.pasta_visitantes');
        if (! is_dir($pasta)) {
            mkdir($pasta, 0775, true);
        }
        if (! is_file(config('demo.template')) || ! copy(config('demo.template'), self::caminho($id))) {
            abort(503, 'Demonstração indisponível no momento.');
        }
    }

    /** Tela de login sem cópia: lê o modelo, sem poder alterá-lo. */
    public static function usarModeloSomenteLeitura(): void
    {
        config(['database.connections.demo_visitante' => [
            'driver' => 'sqlite',
            'database' => config('demo.template'),
            'prefix' => '',
            'foreign_key_constraints' => true,
            'options' => [\PDO::SQLITE_ATTR_OPEN_FLAGS => \PDO::SQLITE_OPEN_READONLY],
        ]]);
        DB::purge('demo_visitante');
        DB::setDefaultConnection('demo_visitante');
    }

    public static function usar(string $id): void
    {
        $arquivo = self::caminho($id);
        touch($arquivo); // inatividade conta a partir do último acesso (demo:limpar)

        config(['database.connections.demo_visitante' => [
            'driver' => 'sqlite',
            'database' => $arquivo,
            'prefix' => '',
            'foreign_key_constraints' => true,
        ]]);
        DB::purge('demo_visitante');
        DB::setDefaultConnection('demo_visitante');
    }
}
