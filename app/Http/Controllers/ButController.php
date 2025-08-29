<?php

namespace App\Http\Controllers;

use App\Models\But;
use App\Models\Game;
use App\Models\Joueur;
use App\Models\Equipe;
use Illuminate\Http\Request;

class ButController extends Controller
{
    public function index($gameId)
{
    $game = Game::with([
        'buts.joueur', 
        'buts.equipe',
        'equipeDomicile',
        'equipeVisiteur',
        'competition'
    ])->findOrFail($gameId);
    
    // Statistiques
    $stats = [
        'total' => $game->buts->count(),
        'domicile' => $game->buts->where('equipe_id', $game->equipe_domicile_id)->count(),
        'visiteur' => $game->buts->where('equipe_id', $game->equipe_visiteur_id)->count(),
        'normal' => $game->buts->where('type', 'normal')->count(),
        'penalty' => $game->buts->where('type', 'penalty')->count(),
        'csc' => $game->buts->where('type', 'csc')->count()
    ];
    
    return view('admin.buts.index', compact('game', 'stats'));
}

    public function create($gameId)
    {
        $game = Game::with(['equipeDomicile', 'equipeVisiteur'])->findOrFail($gameId);
        $equipes = [$game->equipeDomicile, $game->equipeVisiteur];
        
        return view('admin.buts.create', compact('game', 'equipes'));
    }

    public function getJoueurs($equipeId)
{
    $joueurs = Joueur::where('equipe_id', $equipeId)->get();
    return response()->json($joueurs);
}

    public function store(Request $request, $gameId)
    {
        $request->validate([
            'joueur_id' => 'required|exists:joueurs,id',
            'equipe_id' => 'required|exists:equipes,id',
            'minute' => 'required|integer|min:1|max:120',
            'type' => 'required|in:normal,penalty,csc',
            'description' => 'nullable|string|max:500'
        ]);

        But::create([
            'game_id' => $gameId,
            'joueur_id' => $request->joueur_id,
            'equipe_id' => $request->equipe_id,
            'minute' => $request->minute,
            'type' => $request->type,
            'description' => $request->description
        ]);

        // Mettre à jour le score du match
        $this->updateGameScore($gameId);

        return redirect()->route('admin.buts.index', $gameId)
            ->with('success', 'But enregistré avec succès.');
    }

    public function edit($gameId, $butId)
    {
        $but = But::with(['game', 'joueur', 'equipe'])->findOrFail($butId);
        $game = $but->game;
        $equipes = [$game->equipeDomicile, $game->equipeVisiteur];
        
        return view('admin.buts.edit', compact('but', 'game', 'equipes'));
    }

    public function update(Request $request, $gameId, $butId)
    {
        $but = But::findOrFail($butId);

        $request->validate([
            'joueur_id' => 'required|exists:joueurs,id',
            'equipe_id' => 'required|exists:equipes,id',
            'minute' => 'required|integer|min:1|max:120',
            'type' => 'required|in:normal,penalty,csc',
            'description' => 'nullable|string|max:500'
        ]);

        $but->update($request->all());

        // Mettre à jour le score du match
        $this->updateGameScore($gameId);

        return redirect()->route('admin.buts.index', $gameId)
            ->with('success', 'But modifié avec succès.');
    }

    public function destroy($gameId, $butId)
    {
        $but = But::findOrFail($butId);
        $but->delete();

        // Mettre à jour le score du match
        $this->updateGameScore($gameId);

        return redirect()->route('admin.buts.index', $gameId)
            ->with('success', 'But supprimé avec succès.');
    }

    private function updateGameScore($gameId)
    {
        $game = Game::with('buts')->findOrFail($gameId);
        
        $scoreDomicile = $game->buts->where('equipe_id', $game->equipe_domicile_id)->count();
        $scoreVisiteur = $game->buts->where('equipe_id', $game->equipe_visiteur_id)->count();
        
        $game->update([
            'score_domicile' => $scoreDomicile,
            'score_visiteur' => $scoreVisiteur
        ]);
    }

    
    
}