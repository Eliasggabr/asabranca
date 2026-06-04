<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class CheckAdmin
{
    /**
     * Handle an incoming request.
     */
    public function handle(Request $request, Closure $next): Response
    {
        // Mudamos 'is_admin' para 'adm', que é o nome real da tua coluna no banco de dados!
        if (auth()->check() && auth()->user()->adm) {
            return $next($request);
        }

        return redirect('/')->with('error', 'Acesso restrito aos administradores.');
    }
}