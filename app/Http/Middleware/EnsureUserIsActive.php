<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * O login já recusa contas inativas, mas uma sessão aberta antes do
 * desligamento (ou um cookie "lembrar de mim") continuava válida. Este
 * middleware encerra a sessão em qualquer requisição de conta inativa.
 */
class EnsureUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->ativo === false) {
            Auth::guard('web')->logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect()->route('login')
                ->withErrors(['form.email' => 'Esta conta está desativada. Entre em contato com o RH.']);
        }

        return $next($request);
    }
}
