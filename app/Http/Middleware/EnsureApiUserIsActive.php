<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureApiUserIsActive
{
    public function handle(Request $request, Closure $next): Response
    {
        $user = $request->user();

        if ($user && $user->ativo === false) {
            return response()->json([
                'message' => 'Esta conta está desativada.',
            ], 403);
        }

        return $next($request);
    }
}
