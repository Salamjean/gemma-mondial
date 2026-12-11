<?php

use App\Http\Controllers\Pharmacy\DrugSaleController;
use Illuminate\Support\Facades\Route;


Route::middleware(['auth'])->group(function () {

    Route::middleware('isPharmacist')->group(function () {

        Route::prefix('pharmacy')->name('pharmacy.')->namespace('\App\Http\Controllers\Pharmacy')->group(function () {

            Route::post('drug/import', 'DrugImportController@import')->name('drug.import');
            Route::get('drug/import/template', 'DrugImportController@template')->name('drug.import.template');

            Route::resource('drug', DrugController::class);

            Route::prefix('payment')->name('payment.')->group(function () {

                Route::get('direct', [DrugSaleController::class, 'directSale'])->name('direct');
                Route::post('direct', [DrugSaleController::class, 'storeDirectSale'])->name('direct.store');
                Route::get('pending', [DrugSaleController::class, 'pending'])->name('pending');
                Route::get('history', [DrugSaleController::class, 'history'])->name('history');
                Route::get('cancelled', [DrugSaleController::class, 'cancelled'])->name('cancelled');
                Route::get('show/{id}', [DrugSaleController::class, 'show'])->name('show');
                Route::get('detail/{id}', [DrugSaleController::class, 'detail'])->name('detail');
                Route::get('pay/{id}', [DrugSaleController::class, 'pay'])->name('pay');
                Route::delete('cancel/{id}', [DrugSaleController::class, 'cancel'])->name('cancel');
                Route::post('reinstate/{id}', [DrugSaleController::class, 'reinstate'])->name('reinstate');
                Route::delete('protocol-item/{id}', [DrugSaleController::class, 'removeProtocolItem'])->name('protocol.remove');

                Route::get('impression/{id}', [DrugSaleController::class, 'payImpression'])->name('payImpression');


                Route::get('indicate', [DrugSaleController::class, 'indicate'])->name('indicate');


            });

        });

    });
});
