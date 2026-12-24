<?php

use Illuminate\Foundation\Application;
use Illuminate\Foundation\Configuration\Exceptions;
use Illuminate\Foundation\Configuration\Middleware;
use Illuminate\Http\Request;

return Application::configure(basePath: dirname(__DIR__))
    ->withRouting(
        web: __DIR__.'/../routes/web.php',
        api: __DIR__.'/../routes/api.php',
        commands: __DIR__.'/../routes/console.php',
        health: '/up',
    )
    ->withMiddleware(function (Middleware $middleware): void {
        // Atrás do proxy reverso (Traefik/Easypanel): confia nos cabeçalhos X-Forwarded-*
        // para gerar URLs https e registrar o IP real no log de auditoria.
        $middleware->trustProxies(at: '*');

        // Demo isolada (DEMO_ISOLADO): banco SQLite próprio por visitante, escolhido
        // antes de sessão/rotas tocarem o banco (append: depois do TrustProxies, IP real). Cookie aleatório, sem criptografia.
        $middleware->append(\App\Http\Middleware\UsarBancoDemoDoVisitante::class);
        $middleware->encryptCookies(except: ['demo_id']);

        // Conta desativada (desligamento) perde a sessão já aberta, não só o próximo login.
        $middleware->appendToGroup('web', \App\Http\Middleware\EnsureUserIsActive::class);

        $middleware->alias([
            'twofactor' => \App\Http\Middleware\EnsureTwoFactorVerified::class,
            // Conta desativada na API retorna 403 ao invés de redirecionar (aplicado após auth:sanctum nas rotas v1).
            'api.active' => \App\Http\Middleware\EnsureApiUserIsActive::class,
            // Abilities dos tokens Sanctum (leitura/escrita).
            'ability' => \Laravel\Sanctum\Http\Middleware\CheckForAnyAbility::class,
            'abilities' => \Laravel\Sanctum\Http\Middleware\CheckAbilities::class,
        ]);
    })
    ->withExceptions(function (Exceptions $exceptions): void {
        $exceptions->shouldRenderJsonWhen(
            fn (Request $request) => $request->is('api/*'),
        );
    })->create();
