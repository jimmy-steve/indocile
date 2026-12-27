<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\PublicPageController;
use App\Http\Controllers\Admin\DashboardController;

/*
|--------------------------------------------------------------------------
| FAÇADE PUBLIQUE — INDOCILE
|--------------------------------------------------------------------------
*/

Route::controller(PublicPageController::class)->group(function () {

    Route::get('/', 'home')->name('home');

    Route::get('/culture', 'culture')->name('culture');

    Route::get('/musique', 'musique')->name('musique');

    Route::get('/artistes', 'artistes')->name('artistes');

    Route::get('/fanzines', 'fanzines')->name('fanzines');

    Route::get('/repertoire', 'repertoire')->name('repertoire');

    Route::get('/communaute', 'communaute')->name('communaute');

    Route::get('/recherche', 'search')->name('search');
});

/*
|--------------------------------------------------------------------------
| SYSTÈME DE DESIGN
|--------------------------------------------------------------------------
*/

Route::view('/design', 'pages.design-system')
    ->name('design');

/*
|--------------------------------------------------------------------------
| ESPACE MEMBRE
|--------------------------------------------------------------------------
*/

Route::get('/dashboard', function () {
    return view('dashboard');
})->middleware(['auth', 'verified'])->name('dashboard');

Route::middleware('auth')->group(function () {

    Route::get('/profile', [ProfileController::class, 'edit'])
        ->name('profile.edit');

    Route::patch('/profile', [ProfileController::class, 'update'])
        ->name('profile.update');

    Route::delete('/profile', [ProfileController::class, 'destroy'])
        ->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| QUARTIER GÉNÉRAL — ADMINISTRATION
|--------------------------------------------------------------------------
*/

Route::prefix('admin')
    ->name('admin.')
    ->middleware(['auth', 'role:admin'])
    ->group(function () {

        Route::get('/', [DashboardController::class, 'index'])
            ->name('dashboard');
    });

require __DIR__ . '/auth.php';
