<?php

use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\BrandSettingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Demos\PosDemoController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SystemProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/sistemas/{systemProject:slug}', [SystemProjectController::class, 'show'])->name('systems.show');
Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('sitemap');

Route::prefix('demos/inventario-pos')->name('demos.pos.')->group(function () {
    Route::get('/', [PosDemoController::class, 'index'])->name('index');
    Route::post('/productos', [PosDemoController::class, 'storeProduct'])->middleware('throttle:30,1')->name('products.store');
    Route::patch('/productos/{posProduct}/stock', [PosDemoController::class, 'restockProduct'])->middleware('throttle:30,1')->name('products.restock');
    Route::delete('/productos/{posProduct}', [PosDemoController::class, 'destroyProduct'])->middleware('throttle:30,1')->name('products.destroy');
    Route::post('/ventas', [PosDemoController::class, 'storeSale'])->middleware('throttle:30,1')->name('sales.store');
    Route::post('/reiniciar', [PosDemoController::class, 'resetDemo'])->middleware('throttle:10,1')->name('reset');
});

Route::post('/contacto', [ContactMessageController::class, 'store'])
    ->middleware('throttle:5,1')
    ->name('contact.store');

Route::middleware('guest')->group(function () {
    Route::get('/admin/login', [LoginController::class, 'showLoginForm'])->name('login');
    Route::post('/admin/login', [LoginController::class, 'login'])
        ->middleware('throttle:10,1')
        ->name('login.attempt');
});

Route::middleware('auth')->group(function () {
    Route::post('/admin/logout', [LoginController::class, 'logout'])->name('logout');

    Route::prefix('sistemas')->name('systems.')->group(function () {
        Route::post('/', [SystemProjectController::class, 'store'])->name('store');
        Route::put('/{systemProject}', [SystemProjectController::class, 'update'])->name('update');
        Route::delete('/{systemProject}', [SystemProjectController::class, 'destroy'])->name('destroy');
    });

    Route::put('/marca', [BrandSettingController::class, 'update'])->name('brand.update');

    Route::prefix('mensajes')->name('messages.')->group(function () {
        Route::get('/', [ContactMessageController::class, 'index'])->name('index');
        Route::patch('/{contactMessage}/estado', [ContactMessageController::class, 'updateStatus'])->name('status');
        Route::delete('/{contactMessage}', [ContactMessageController::class, 'destroy'])->name('destroy');
    });
});
