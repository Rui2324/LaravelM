<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class CheckUserType
{
    /**
     * Verifica se o utilizador autenticado tem o tipo correto.
     */
    public function handle(Request $request, Closure $next, string $type)
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        if (Auth::user()->user_type !== $type) {
            // Caso o user não tenha permissão, volta ao dashboard geral
            return redirect('/dashboard');
        }

        return $next($request);
    }
}
