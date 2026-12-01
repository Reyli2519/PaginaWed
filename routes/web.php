<?php

use App\Http\Controllers\BrandSettingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SystemProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');

Route::prefix('sistemas')->name('systems.')->group(function () {
    Route::post('/', [SystemProjectController::class, 'store'])->name('store');
    Route::delete('/{systemProject}', [SystemProjectController::class, 'destroy'])->name('destroy');
});

Route::put('/marca', [BrandSettingController::class, 'update'])->name('brand.update');

Route::post('/contacto', [ContactMessageController::class, 'store'])->name('contact.store');

Route::prefix('mensajes')->name('messages.')->group(function () {
    Route::get('/', [ContactMessageController::class, 'index'])->name('index');
    Route::patch('/{contactMessage}/estado', [ContactMessageController::class, 'updateStatus'])->name('status');
    Route::delete('/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('destroy');
});
