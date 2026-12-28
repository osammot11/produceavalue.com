<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\AuditRequestController;
use App\Http\Controllers\ConsultingRequestController;
use App\Http\Controllers\QuoteRequestController;
use App\Http\Controllers\ServiceController;
use App\Http\Controllers\SitemapController;
use App\Http\Middleware\EnsurePavAdmin;
use Illuminate\Support\Facades\Route;

Route::view('/', 'home')->name('home');

Route::get('/servizi', [ServiceController::class, 'index'])->name('servizi');
Route::get('/servizi/{slug}', [ServiceController::class, 'show'])->name('servizi.show');

Route::view('/risultati', 'risultati')->name('risultati');
Route::view('/garanzia', 'garanzia')->name('garanzia');

Route::view('/audit', 'audit')->name('audit');
Route::post('/audit', [AuditRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('audit.store');

Route::view('/preventivo', 'preventivo')->name('preventivo');
Route::post('/preventivo', [QuoteRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('preventivo.store');

Route::view('/consulenza', 'consulenza')->name('consulenza');
Route::post('/consulenza', [ConsultingRequestController::class, 'store'])
    ->middleware('throttle:5,10')
    ->name('consulenza.store');

Route::view('/privacy', 'privacy')->name('privacy');
Route::view('/cookie', 'cookie')->name('cookie');

Route::get('/sitemap.xml', SitemapController::class)->name('sitemap');

/*
| Pagina riservata per leggere le richieste ricevute.
| Attiva solo se PAV_ADMIN_PASSWORD è impostata nel .env.
*/
Route::prefix('admin')->name('admin')->group(function () {
    Route::get('/accesso', [AdminController::class, 'loginForm'])->name('.login');
    Route::post('/accesso', [AdminController::class, 'login'])
        ->middleware('throttle:5,1')
        ->name('.login.store');

    Route::middleware(EnsurePavAdmin::class)->group(function () {
        Route::get('/', [AdminController::class, 'index'])->name('');
        Route::get('/audit/{audit}', [AdminController::class, 'audit'])->name('.audit');
        Route::get('/preventivi/{quote}', [AdminController::class, 'quote'])->name('.quote');
        Route::get('/consulenze/{consulting}', [AdminController::class, 'consulting'])->name('.consulting');
        Route::post('/esci', [AdminController::class, 'logout'])->name('.logout');
    });
});

/*
| Varianti estetiche della home, per confrontare stili grafici.
| Solo in locale: in produzione queste rotte non esistono.
*/
if (app()->environment('local')) {
    Route::view('/varianti', 'varianti.index')->name('varianti');
    Route::get('/varianti/{stile}', function (string $stile) {
        abort_unless(array_key_exists($stile, config('varianti')), 404);

        return view('varianti.'.$stile, ['stile' => $stile]);
    })->name('varianti.show');
}
