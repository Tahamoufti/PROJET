<?php

use App\Http\Controllers\AuthController;
use App\Http\Controllers\AnalyticsController;
use App\Http\Controllers\CommuneController;
use App\Http\Controllers\CompteController;
use App\Http\Controllers\DatabaseController;
use App\Http\Controllers\ProjetController;
use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| Web Routes
|--------------------------------------------------------------------------
*/

// Routes publiques (non authentifié)
Route::middleware('guest')->group(function () {
    Route::get('/',      [AuthController::class, 'showLogin'])->name('login');
    Route::get('/login', [AuthController::class, 'showLogin']);
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
});

// Routes protégées (authentifié)
Route::middleware('auth')->group(function () {

    Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

    // Explorateur des communes
    Route::get('/communes',         [CommuneController::class, 'index'])->name('explorer.index');
    Route::get('/communes/{commune}', [CommuneController::class, 'show'])->name('communes.show');

    // Analytiques / KPIs
    Route::get('/analytics', [AnalyticsController::class, 'index'])->name('analytics.index');

    // Base tabulaire
    Route::get('/database', [DatabaseController::class, 'index'])->name('database.index');

    // Projets / Planification
    Route::get('/projets',               [ProjetController::class, 'index'])->name('projets.index');
    Route::post('/projets',              [ProjetController::class, 'store'])->name('projets.store');
    Route::patch('/projets/{projet}/approve', [ProjetController::class, 'approve'])->name('projets.approve');
    Route::delete('/projets/{projet}',   [ProjetController::class, 'destroy'])->name('projets.destroy');

    // Gestion des comptes (Admin seulement)
    Route::middleware('role:Admin')->group(function () {
        Route::get('/comptes',           [CompteController::class, 'index'])->name('comptes.index');
        Route::post('/comptes',          [CompteController::class, 'store'])->name('comptes.store');
        Route::delete('/comptes/{user}', [CompteController::class, 'destroy'])->name('comptes.destroy');
    });

    // Paramètres
    Route::get('/settings', fn() => view('settings.index'))->name('settings.index');
});
