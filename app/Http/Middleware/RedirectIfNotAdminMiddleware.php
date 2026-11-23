<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Accès réservé aux administrateurs (role_as = admin) dont le compte est actif.
 */
class RedirectIfNotAdminMiddleware
{
    public function handle(Request $request, Closure $next): Response
    {
        if (!Auth::check()) {
            return redirect('/login');
        }

        $user = Auth::user();
        if ($user->role_as !== 'admin') {
            return redirect('/dashboard');
        }

        $admin = $user->admin()->withTrashed()->first();
        if (!$admin || !$admin->isActive()) {
            Auth::logout();
            $request->session()->invalidate();
            $request->session()->regenerateToken();

            return redirect('/login')->withErrors('Votre compte administrateur est suspendu ou désactivé.');
        }

        return $next($request);
    }
}
