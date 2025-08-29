<?php

use App\Http\Controllers\ButController;
use App\Http\Controllers\EquipeController;
use App\Http\Controllers\JoueurController;
use App\Http\Controllers\CompetitionController;
use App\Http\Controllers\GameController;
use App\Http\Controllers\Visiteur\CompetitionController as VisiteurCompetitionController;
use App\Http\Controllers\Visiteur\GameController as VisiteurGameController;
use Illuminate\Support\Facades\Route;

// Routes publiques
Route::get('/', function () {
    return view('welcome');
})->name('home');

Route::get('/equipes', [EquipeController::class, 'index'])->name('equipes.index');
Route::get('/equipes/{id}', [EquipeController::class, 'show'])->name('equipes.show');

// Routes compétitions visiteurs
Route::get('/competitions', [VisiteurCompetitionController::class, 'index'])->name('competitions.index');
Route::get('/competitions/{id}', [VisiteurCompetitionController::class, 'show'])->name('competitions.show');

// Routes matches visiteurs
Route::get('/matches', [VisiteurGameController::class, 'index'])->name('games.index');
Route::get('/matches/{id}', [VisiteurGameController::class, 'show'])->name('games.show');

// Authentification simple
Route::get('/login', function () {
    return view('auth.login');
})->name('login');

Route::post('/login', function () {
    $credentials = request()->only('email', 'password');
    
    if ($credentials['email'] === 'admin@example.com' && $credentials['password'] === 'admin123') {
        session(['admin' => true]);
        return redirect()->route('admin.dashboard');
    }

    return back()->withErrors(['email' => 'Identifiants incorrects']);
});

Route::post('/logout', function () {
    session()->forget('admin');
    return redirect('/');
})->name('logout');

// Routes admin protégées
Route::middleware(['web', \App\Http\Middleware\AdminMiddleware::class])->prefix('admin')->group(function () {
    
    // Route dashboard admin
    Route::get('/dashboard', function () {
        return view('admin.dashboard');
    })->name('admin.dashboard');

    // Routes des équipes
    Route::get('/equipes', [EquipeController::class, 'adminIndex'])->name('admin.equipes.index');
    Route::get('/equipes/create', [EquipeController::class, 'create'])->name('admin.equipes.create');
    Route::post('/equipes', [EquipeController::class, 'store'])->name('admin.equipes.store');
    Route::get('/equipes/{id}', [EquipeController::class, 'adminShow'])->name('admin.equipes.show');
    Route::get('/equipes/{id}/edit', [EquipeController::class, 'edit'])->name('admin.equipes.edit');
    Route::put('/equipes/{id}', [EquipeController::class, 'update'])->name('admin.equipes.update');
    Route::delete('/equipes/{id}', [EquipeController::class, 'destroy'])->name('admin.equipes.destroy');

    // Routes des joueurs
    Route::get('/equipes/{equipeId}/joueurs', [JoueurController::class, 'index'])->name('admin.joueurs.index');
    Route::get('/equipes/{equipeId}/joueurs/create', [JoueurController::class, 'create'])->name('admin.joueurs.create');
    Route::post('/equipes/{equipeId}/joueurs', [JoueurController::class, 'store'])->name('admin.joueurs.store');
    Route::get('/equipes/{equipeId}/joueurs/{joueurId}', [JoueurController::class, 'show'])->name('admin.joueurs.show');
    Route::get('/equipes/{equipeId}/joueurs/{joueurId}/edit', [JoueurController::class, 'edit'])->name('admin.joueurs.edit');
    Route::put('/equipes/{equipeId}/joueurs/{joueurId}', [JoueurController::class, 'update'])->name('admin.joueurs.update');
    Route::delete('/equipes/{equipeId}/joueurs/{joueurId}', [JoueurController::class, 'destroy'])->name('admin.joueurs.destroy');

    // Routes des compétitions
    Route::get('/competitions', [CompetitionController::class, 'index'])->name('admin.competitions.index');
    Route::get('/competitions/create', [CompetitionController::class, 'create'])->name('admin.competitions.create');
    Route::post('/competitions', [CompetitionController::class, 'store'])->name('admin.competitions.store');
    Route::get('/competitions/{id}', [CompetitionController::class, 'show'])->name('admin.competitions.show');
    Route::get('/competitions/{id}/edit', [CompetitionController::class, 'edit'])->name('admin.competitions.edit');
    Route::put('/competitions/{id}', [CompetitionController::class, 'update'])->name('admin.competitions.update');
    Route::delete('/competitions/{id}', [CompetitionController::class, 'destroy'])->name('admin.competitions.destroy');

    // Routes des matches
    Route::get('/games', [GameController::class, 'index'])->name('admin.games.index');
    Route::get('/games/create', [GameController::class, 'create'])->name('admin.games.create');
    Route::post('/games', [GameController::class, 'store'])->name('admin.games.store');
    Route::get('/games/{id}', [GameController::class, 'show'])->name('admin.games.show');
    Route::get('/games/{id}/edit', [GameController::class, 'edit'])->name('admin.games.edit');
    Route::put('/games/{id}', [GameController::class, 'update'])->name('admin.games.update');
    Route::delete('/games/{id}', [GameController::class, 'destroy'])->name('admin.games.destroy');
});

// Routes pour les buts
Route::get('/games/{gameId}/buts', [ButController::class, 'index'])->name('admin.buts.index');
Route::get('/games/{gameId}/buts/create', [ButController::class, 'create'])->name('admin.buts.create');
Route::post('/games/{gameId}/buts', [ButController::class, 'store'])->name('admin.buts.store');
Route::get('/games/{gameId}/buts/{butId}/edit', [ButController::class, 'edit'])->name('admin.buts.edit');
Route::put('/games/{gameId}/buts/{butId}', [ButController::class, 'update'])->name('admin.buts.update');
Route::delete('/games/{gameId}/buts/{butId}', [ButController::class, 'destroy'])->name('admin.buts.destroy');

// API pour les joueurs - CORRECTION DE LA ROUTE
Route::get('/admin/api/equipes/{equipeId}/joueurs', [ButController::class, 'getJoueurs'])->name('api.joueurs.by_equipe');