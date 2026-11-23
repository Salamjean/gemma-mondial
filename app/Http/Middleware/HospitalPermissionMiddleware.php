<?php

namespace App\Http\Middleware;

use App\Support\HospitalPermissions;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Symfony\Component\HttpFoundation\Response;

/**
 * Bloque, pour le compte hôpital, les actions retirées par son administrateur.
 * Un administrateur qui a ouvert l'hôpital garde tous les droits.
 */
class HospitalPermissionMiddleware
{
    public const MESSAGE = 'Action non autorisée par votre administrateur.';

    public function handle(Request $request, Closure $next): Response
    {
        $user = Auth::user();

        if (!$user || $user->role_as !== 'hospital' || HospitalPermissions::isImpersonating()) {
            return $next($request);
        }

        $resolved = HospitalPermissions::resolve(optional($request->route())->getName());
        $hospitalId = optional($user->hospital)->id;

        if ($resolved && $hospitalId && HospitalPermissions::isRestricted($hospitalId, ...$resolved)) {
            if ($request->expectsJson() || $request->ajax()) {
                return response()->json(['status' => 'error', 'message' => self::MESSAGE], 403);
            }

            $previous = url()->previous();
            $fallback = route('dashboard');

            return redirect($previous && $previous !== $request->fullUrl() ? $previous : $fallback)
                ->with('error', self::MESSAGE);
        }

        return $next($request);
    }
}
