<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureTwoFactorVerified
{
    /**
     * Perfis sensíveis (Admin TI, Admin TI Backup, Autoridade, RH Principal) precisam
     * confirmar o código de verificação enviado por e-mail antes de acessar o sistema.
     */
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        // Demo isolada: dados fictícios e e-mails falsos, sem código de verificação.
        if (config('demo.isolado')) {
            return $next($request);
        }

        if ($user && $user->precisaDeSegundoFator() && ! $request->session()->get('two_factor_verified')) {
            return redirect()->route('2fa.challenge');
        }

        return $next($request);
    }
}
