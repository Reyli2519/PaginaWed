<?php

use App\Http\Controllers\Admin\PricingPlanController;
use App\Http\Controllers\Apps\BookingController;
use App\Http\Controllers\Apps\ReceiptApiController;
use App\Http\Controllers\Apps\ShowcaseController;
use App\Http\Controllers\Auth\LoginController;
use App\Http\Controllers\Auth\PasswordController;
use App\Http\Controllers\BrandSettingController;
use App\Http\Controllers\ContactMessageController;
use App\Http\Controllers\Demos\PosDemoController;
use App\Http\Controllers\PortfolioController;
use App\Http\Controllers\SystemProjectController;
use Illuminate\Support\Facades\Route;

Route::get('/', [PortfolioController::class, 'index'])->name('portfolio.index');
Route::get('/sistemas/{systemProject:slug}', [SystemProjectController::class, 'show'])->name('systems.show');
Route::get('/sitemap.xml', [PortfolioController::class, 'sitemap'])->name('sitemap');
Route::get('/api/v1/tasa-bcv', [PosDemoController::class, 'bcvRateApi'])
    ->middleware('throttle:30,1')
    ->name('api.bcv.rate');

// Páginas de ejemplo: Menú Digital, Catálogo Virtual y Web Corporativa PyME
Route::prefix('ejemplos')->name('showcases.')->group(function () {
    Route::get('/menu-digital', [ShowcaseController::class, 'menuDigital'])->name('menu');
    Route::get('/catalogo-virtual', [ShowcaseController::class, 'catalogoVirtual'])->name('catalog');
    Route::get('/web-pyme', [ShowcaseController::class, 'webPyme'])->name('pyme');
});

// Vista previa privada (no listada en catálogo ni en sitemap)
Route::get('/preview/horno-28', [ShowcaseController::class, 'previewHorno28'])->name('previews.horno28');

// Sistema 1: BitacoraPOS (Inventario y Ventas Multimoneda)
Route::redirect('/demos/inventario-pos', '/apps/inventario-pos', 301);
Route::prefix('apps/inventario-pos')->name('demos.pos.')->group(function () {
    Route::get('/', [PosDemoController::class, 'index'])->name('index');
    Route::post('/productos', [PosDemoController::class, 'storeProduct'])->middleware('throttle:30,1')->name('products.store');
    Route::patch('/productos/{posProduct}/stock', [PosDemoController::class, 'restockProduct'])->middleware('throttle:30,1')->name('products.restock');
    Route::delete('/productos/{posProduct}', [PosDemoController::class, 'destroyProduct'])->middleware(['auth', 'throttle:30,1'])->name('products.destroy');
    Route::post('/ventas', [PosDemoController::class, 'storeSale'])->middleware('throttle:30,1')->name('sales.store');
    Route::get('/exportar-ventas', [PosDemoController::class, 'exportSalesCsv'])->name('sales.export');
    Route::post('/reiniciar', [PosDemoController::class, 'resetDemo'])->middleware('auth')->name('reset');
});

// Sistema 2: AgendaPro (Portal de Citas y Reservas)
Route::prefix('apps/citas-reservas')->name('apps.bookings.')->group(function () {
    Route::get('/', [BookingController::class, 'index'])->name('index');
    Route::post('/citas', [BookingController::class, 'storeAppointment'])->middleware('throttle:30,1')->name('appointments.store');
    Route::patch('/citas/{appointment}/estado', [BookingController::class, 'updateStatus'])->middleware('throttle:30,1')->name('appointments.status');
    Route::delete('/citas/{appointment}', [BookingController::class, 'destroyAppointment'])->middleware(['auth', 'throttle:30,1'])->name('appointments.destroy');
    Route::post('/servicios', [BookingController::class, 'storeService'])->middleware('throttle:20,1')->name('services.store');
});

// Sistema 3: NotifyDocs API (Comprobantes y Alertas + REST API v1)
Route::prefix('apps/api-comprobantes')->name('apps.receipts.')->group(function () {
    Route::get('/', [ReceiptApiController::class, 'index'])->name('index');
    Route::post('/comprobantes', [ReceiptApiController::class, 'storeWeb'])->middleware('throttle:30,1')->name('store');
    Route::delete('/comprobantes/{digitalReceipt}', [ReceiptApiController::class, 'destroy'])->middleware(['auth', 'throttle:30,1'])->name('destroy');
});

Route::prefix('api/v1/comprobantes')->name('api.receipts.')->middleware('throttle:60,1')->group(function () {
    Route::get('/', [ReceiptApiController::class, 'apiIndex'])->name('index');
    Route::post('/', [ReceiptApiController::class, 'apiStore'])->name('store');
    Route::get('/{receiptNumber}', [ReceiptApiController::class, 'apiShow'])->name('show');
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
    Route::get('/admin/seguridad', [PasswordController::class, 'edit'])->name('admin.security');
    Route::put('/admin/seguridad/password', [PasswordController::class, 'update'])
        ->middleware('throttle:10,1')
        ->name('admin.password.update');

    Route::prefix('admin/planes')->name('admin.plans.')->group(function () {
        Route::get('/', [PricingPlanController::class, 'index'])->name('index');
        Route::post('/', [PricingPlanController::class, 'store'])->name('store');
        Route::put('/{pricingPlan}', [PricingPlanController::class, 'update'])->name('update');
        Route::delete('/{pricingPlan}', [PricingPlanController::class, 'destroy'])->name('destroy');
    });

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
