<?php

use App\Http\Controllers\Admin\AdminSpaceController;
use Illuminate\Support\Facades\Route;

/*
| Espace administrateur : supervision des hôpitaux (hors DMHP) attribués par le super admin.
*/
Route::middleware(['auth', 'isAdmin'])->prefix('admin')->name('admin.')->group(function () {
    Route::get('/', [AdminSpaceController::class, 'dashboard'])->name('dashboard');
    Route::get('hopitaux', [AdminSpaceController::class, 'hospitals'])->name('hospitals');
    Route::post('hopitaux/{hospital}/ouvrir', [AdminSpaceController::class, 'openHospital'])->name('hospitals.open');
    Route::get('hopitaux/{hospital}/acces', [AdminSpaceController::class, 'access'])->name('hospitals.access');
    Route::post('hopitaux/{hospital}/acces', [AdminSpaceController::class, 'updateAccess'])->name('hospitals.access.update');
    Route::get('profil', [AdminSpaceController::class, 'profile'])->name('profile');
    Route::post('profil', [AdminSpaceController::class, 'updateProfile'])->name('profile.update');
});

// Retour à l'espace administrateur depuis un hôpital ouvert (l'utilisateur connecté est alors le compte hôpital)
Route::middleware(['auth'])->post('admin/revenir', [AdminSpaceController::class, 'leaveHospital'])->name('admin.leave');
