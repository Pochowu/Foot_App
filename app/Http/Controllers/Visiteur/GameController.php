<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Game;
use Illuminate\Http\Request;

class GameController extends Controller
{
    /**
     * Display a listing of the games.
     */
    public function index()
    {
        // Récupérer les matches non annulés avec pagination
        $games = Game::with(['competition', 'equipeDomicile', 'equipeVisiteur'])
                    ->where('statut', '!=', 'annulé')
                    ->orderBy('date_match', 'desc')
                    ->orderBy('heure', 'desc')
                    ->paginate(10);

        return view('visiteur.games.index', compact('games'));
    }

    /**
     * Display the specified game.
     */
    public function show($id)
    {
        // Récupérer le match avec toutes les relations
        $game = Game::with([
            'competition',
            'equipeDomicile',
            'equipeVisiteur',
            'equipeDomicile.joueurs',
            'equipeVisiteur.joueurs'
        ])->findOrFail($id);

        return view('visiteur.games.show', compact('game'));
    }
}