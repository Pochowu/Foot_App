<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;

class AdminMiddleware
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle(Request $request, Closure $next)
    {
        // Vérifie si l'utilisateur est connecté en tant qu'admin
        if (!session('admin')) {
            return redirect('/login')->with('error', 'Accès réservé aux administrateurs');
        }

        return $next($request);
    }
}