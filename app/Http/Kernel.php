<?php

namespace App\Http;

use Illuminate\Foundation\Http\Kernel as HttpKernel;

class Kernel extends HttpKernel
{
    /**
     * The application's global HTTP middleware stack.
     *
     * These middleware are run during every request to your application.
     *
     * @var array<int, class-string|string>
     */
    protected $middleware = [
        // \App\Http\Middleware\TrustHosts::class,
        \App\Http\Middleware\TrustProxies::class,
        \Illuminate\Http\Middleware\HandleCors::class,
        \App\Http\Middleware\PreventRequestsDuringMaintenance::class,
        \Illuminate\Foundation\Http\Middleware\ValidatePostSize::class,
        \App\Http\Middleware\TrimStrings::class,
        \Illuminate\Foundation\Http\Middleware\ConvertEmptyStringsToNull::class,
    ];

    /**
     * The application's route middleware groups.
     *
     * @var array<string, array<int, class-string|string>>
     */
    protected $middlewareGroups = [
        'web' => [
            \App\Http\Middleware\EncryptCookies::class,
            \Illuminate\Cookie\Middleware\AddQueuedCookiesToResponse::class,
            \Illuminate\Session\Middleware\StartSession::class,
            \Illuminate\View\Middleware\ShareErrorsFromSession::class,
            \App\Http\Middleware\VerifyCsrfToken::class,
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
            \App\Http\Middleware\BlockDmhpHospitalUsers::class,
        ],

        'api' => [
            // \Laravel\Sanctum\Http\Middleware\EnsureFrontendRequestsAreStateful::class,
            \Illuminate\Routing\Middleware\ThrottleRequests::class.':api',
            \Illuminate\Routing\Middleware\SubstituteBindings::class,
        ],
    ];

    /**
     * The application's middleware aliases.
     *
     * Aliases may be used to conveniently assign middleware to routes and groups.
     *
     * @var array<string, class-string|string>
     */
    protected $middlewareAliases = [
        'auth' => \App\Http\Middleware\Authenticate::class,
        'auth.basic' => \Illuminate\Auth\Middleware\AuthenticateWithBasicAuth::class,
        'auth.session' => \Illuminate\Session\Middleware\AuthenticateSession::class,
        'cache.headers' => \Illuminate\Http\Middleware\SetCacheHeaders::class,
        'can' => \Illuminate\Auth\Middleware\Authorize::class,
        'guest' => \App\Http\Middleware\RedirectIfAuthenticated::class,
        'password.confirm' => \Illuminate\Auth\Middleware\RequirePassword::class,
        'signed' => \App\Http\Middleware\ValidateSignature::class,
        'throttle' => \Illuminate\Routing\Middleware\ThrottleRequests::class,
        'verified' => \Illuminate\Auth\Middleware\EnsureEmailIsVerified::class,
        'role' => \Spatie\Permission\Middlewares\RoleMiddleware::class,
        'permission' => \Spatie\Permission\Middlewares\PermissionMiddleware::class,

        'isSuper' => \App\Http\Middleware\RedirectIfNotSuperAdminMiddleware::class,
        'isHospital' => \App\Http\Middleware\RedirectIfNotHospitalMiddleware::class,

        'isPersonal' => \App\Http\Middleware\PersonalMiddleware::class,

        'isChief' => \App\Http\Middleware\DoctorChiefMiddleware::class,
        'isDoctor' => \App\Http\Middleware\RedirectIfNotDoctorMiddleware::class,

        'isInfirmier' => \App\Http\Middleware\RedirectIfNotInfirmierMiddleware::class,
        'isDoctorOrInfirmier' => \App\Http\Middleware\DoctorOrInfirmier::class,

        'isCashier' => \App\Http\Middleware\RedirectIfNotCashierMiddleware::class,
        'isSecretariat' => \App\Http\Middleware\RedirectIfNotSecretariatMiddleware::class,
        'isAccountant' => \App\Http\Middleware\RedirectIfNotAccountantMiddleware::class,
        'isPatient' => \App\Http\Middleware\RedirectIfNotPatientMiddleware::class,
        'isMaternite' => \App\Http\Middleware\MaterniteMiddleware::class,
        'isPharmacist' => \App\Http\Middleware\PharmacistMiddleware::class,
        'isMinistere' => \App\Http\Middleware\RedirectIfNotMinistereMiddleware::class,
        'isAdmin' => \App\Http\Middleware\RedirectIfNotAdminMiddleware::class,
        'hospitalPermission' => \App\Http\Middleware\HospitalPermissionMiddleware::class,
    ];
}
