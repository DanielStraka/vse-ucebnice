<?php

use App\Http\Controllers\Admin\InzeratyController;
use App\Http\Controllers\Admin\PredmetyController;
use App\Http\Controllers\Admin\UzivateleController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\InzeratController;
use App\Http\Controllers\MojeUcebniceController;
use App\Http\Middleware\EnsureUserIsAdministrator;
use Illuminate\Support\Facades\Route;

Route::get('/', [HomeController::class, 'index'])->name('home');
Route::view('inzeraty', 'inzeraty.index')->name('inzeraty.index');
Route::redirect('dashboard', '/');
Route::get('inzeraty/{inzerat}', [InzeratController::class, 'show'])->whereNumber('inzerat')->name('inzeraty.show');
Route::get('inzeraty/{inzerat}/kontakt', [InzeratController::class, 'kontakt'])
    ->middleware('auth')
    ->whereNumber('inzerat')
    ->name('inzeraty.kontakt');
Route::get('inzeraty/{inzerat}/kontakt/registrace', [InzeratController::class, 'kontaktRegistrace'])
    ->middleware('guest')
    ->whereNumber('inzerat')
    ->name('inzeraty.kontakt.registrace');
Route::view('o-nas', 'o-nas')->name('o-nas');
Route::view('ochrana-osobnich-udaju', 'ochrana-udaju')->name('ochrana-udaju');

Route::middleware(['auth', 'verified'])->group(function () {

    Route::get('moje-ucebnice', [MojeUcebniceController::class, 'index'])->name('moje-ucebnice.index');
    Route::patch('moje-ucebnice/{inzerat}/stav', [MojeUcebniceController::class, 'zmenitStav'])->name('moje-ucebnice.stav');

    Route::get('inzeraty/vytvorit', [InzeratController::class, 'create'])->name('inzeraty.create');
    Route::post('inzeraty', [InzeratController::class, 'store'])->name('inzeraty.store');
    Route::get('inzeraty/{inzerat}/upravit', [InzeratController::class, 'edit'])->name('inzeraty.edit');
    Route::put('inzeraty/{inzerat}', [InzeratController::class, 'update'])->name('inzeraty.update');
    Route::delete('inzeraty/{inzerat}', [InzeratController::class, 'destroy'])->name('inzeraty.destroy');

    Route::middleware(EnsureUserIsAdministrator::class)->prefix('admin')->name('admin.')->group(function () {
        Route::middleware('password.confirm')->group(function () {
            Route::get('uzivatele', [UzivateleController::class, 'index'])->name('uzivatele.index');
            Route::patch('uzivatele/{uzivatel}/stav', [UzivateleController::class, 'zmenitStav'])->name('uzivatele.stav');
            Route::patch('uzivatele/{uzivatel}/role', [UzivateleController::class, 'zmenitRoli'])->name('uzivatele.role');
        });
        Route::get('inzeraty', [InzeratyController::class, 'index'])->name('inzeraty.index');
        Route::get('predmety', [PredmetyController::class, 'index'])->name('predmety.index');
        Route::delete('predmety/nepouzite', [PredmetyController::class, 'smazatNepouzite'])->name('predmety.smazat-nepouzite');
        Route::delete('predmety/{predmet}', [PredmetyController::class, 'destroy'])->whereNumber('predmet')->name('predmety.destroy');
        Route::get('predmety/pridat', [PredmetyController::class, 'create'])->name('predmety.create');
        Route::post('predmety', [PredmetyController::class, 'store'])->name('predmety.store');

    });

});

require __DIR__.'/settings.php';
