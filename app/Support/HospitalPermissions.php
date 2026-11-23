<?php

namespace App\Support;

use App\Models\HospitalRestriction;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Str;

/**
 * Droits du compte hôpital par module et par action (config/hospital_permissions.php).
 */
class HospitalPermissions
{
    /** Clé de session posée quand un administrateur agit dans un hôpital. */
    public const IMPERSONATOR_KEY = 'impersonator_admin_id';
    public const IMPERSONATED_HOSPITAL_KEY = 'impersonated_hospital_id';

    public static function modules(): array
    {
        return config('hospital_permissions.modules', []);
    }

    public static function actions(): array
    {
        return config('hospital_permissions.actions', []);
    }

    /**
     * Module et action d'une route, ou null si la route n'est pas contrôlée (consultation, listes…).
     *
     * @return array{0: string, 1: string}|null
     */
    public static function resolve(?string $routeName): ?array
    {
        if (!$routeName) {
            return null;
        }

        $routeActions = config('hospital_permissions.route_actions', []);

        foreach (self::modules() as $module => $definition) {
            foreach ($definition['prefixes'] as $prefix) {
                $isGroup = Str::endsWith($prefix, '.');
                if ($isGroup ? !Str::startsWith($routeName, $prefix) : $routeName !== $prefix) {
                    continue;
                }

                // Partie du nom à analyser : après le préfixe (groupe) ou après "hospital." (route seule)
                $suffix = $isGroup ? Str::after($routeName, $prefix) : Str::after($routeName, 'hospital.');
                $parts = explode('.', $suffix);

                // On teste du plus précis au plus général : "store.patient", puis "store"
                for ($i = 0; $i < count($parts); $i++) {
                    $candidate = implode('.', array_slice($parts, $i));
                    if (isset($routeActions[$candidate])) {
                        return [$module, $routeActions[$candidate]];
                    }
                }

                return null;
            }
        }

        return null;
    }

    /** Actions réellement présentes dans chaque module (pour n'afficher que des cases utiles). */
    public static function availableActions(): array
    {
        $available = [];
        foreach (Route::getRoutes() as $route) {
            $resolved = self::resolve($route->getName());
            if ($resolved) {
                [$module, $action] = $resolved;
                $available[$module][$action] = true;
            }
        }

        return $available;
    }

    /** Restrictions d'un hôpital sous la forme ["module.action" => true]. */
    public static function restrictionsFor(int $hospitalId): Collection
    {
        return HospitalRestriction::where('hospital_id', $hospitalId)
            ->get(['module', 'action'])
            ->mapWithKeys(fn ($r) => ["{$r->module}.{$r->action}" => true]);
    }

    public static function isRestricted(int $hospitalId, string $module, string $action): bool
    {
        return HospitalRestriction::where('hospital_id', $hospitalId)
            ->where('module', $module)
            ->where('action', $action)
            ->exists();
    }

    public static function isImpersonating(): bool
    {
        return session()->has(self::IMPERSONATOR_KEY);
    }

    /**
     * Motifs (expressions régulières) des adresses interdites à un hôpital,
     * utilisés pour masquer les boutons correspondants dans les pages.
     */
    public static function forbiddenUrlPatterns(int $hospitalId): array
    {
        $restrictions = self::restrictionsFor($hospitalId);
        if ($restrictions->isEmpty()) {
            return [];
        }

        $patterns = [];
        foreach (Route::getRoutes() as $route) {
            $resolved = self::resolve($route->getName());
            if (!$resolved || !$restrictions->has(implode('.', $resolved))) {
                continue;
            }
            // "hospital/doctor/delete/{id}" => ^/hospital/doctor/delete/[^/]+/?$
            $uri = preg_replace('/\\\\\{[^}]+\\\\\}/', '[^/]+', preg_quote('/' . ltrim($route->uri(), '/'), '#'));
            $patterns[] = '^' . $uri . '/?$';
        }

        return array_values(array_unique($patterns));
    }
}
