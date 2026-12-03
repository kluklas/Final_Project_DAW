<?php

use App\Http\Controllers\CompaniesController;
use Illuminate\Support\Facades\Route;

Route::middleware(['auth:web', 'role:SuperAdmin'])->prefix('companies')->name('companies.')->controller(CompaniesController::class)->group(function () {
    Route::get('/', 'index')->name('index');
    Route::get('/listado', 'listado')->name('listado');
    Route::get('/modal/{company?}', 'modal')->name('modal');
    Route::post('/store', 'store')->name('store');
    Route::post('/update/{company}', 'update')->name('update');
    Route::post('updateStatus/{company}', 'updateStatus')->name('updateStatus');
});