<?php

namespace App\Http\Controllers;

use App\Http\Middleware\UsarBancoDemoDoVisitante;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cookie;

class DemoController extends Controller
{
    /** Entra ou troca para um perfil de exemplo (sem senha e sem 2FA: só existe na demo). */
    public function entrar(Request $request, string $perfil): RedirectResponse
    {
        $email = config("demo.perfis.$perfil.1") ?? abort(404);
        $user = User::where('email', $email)->where('ativo', true)->firstOrFail();

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->put('two_factor_verified', true);

        return redirect()->route('dashboard');
    }

    /** Descarta a cópia do visitante: a próxima página nasce com os dados iniciais. */
    public function recomecar(Request $request): RedirectResponse
    {
        $id = (string) $request->cookies->get(UsarBancoDemoDoVisitante::COOKIE, '');

        Auth::guard('web')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if (preg_match('/^[A-Za-z0-9]{32}$/', $id)) {
            @unlink(UsarBancoDemoDoVisitante::caminho($id));
        }

        return redirect()->route('login')->withCookie(Cookie::forget(UsarBancoDemoDoVisitante::COOKIE));
    }
}
