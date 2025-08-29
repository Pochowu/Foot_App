<?php

namespace App\Http\Controllers;

use App\Models\Game;
use App\Models\Competition;
use App\Models\Equipe;
use Illuminate\Http\Request;

class GameController extends Controller
{
    public function index()
{
    $games = Game::with(['competition', 'equipeDomicile', 'equipeVisiteur'])
                ->orderBy('date_match', 'desc')
                ->orderBy('heure', 'desc')
                ->paginate(10); // Changez get() en paginate(10)
                
    return view('admin.games.index', compact('games'));
}

    public function create()
    {
        $competitions = Competition::active()->get();
        $equipes = Equipe::all();
        
        return view('admin.games.create', compact('competitions', 'equipes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'date_match' => 'required|date',
            'heure' => 'required',
            'stade' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'competition_id' => 'required|exists:competitions,id',
            'equipe_domicile_id' => 'required|exists:equipes,id',
            'equipe_visiteur_id' => 'required|exists:equipes,id|different:equipe_domicile_id',
            'score_domicile' => 'nullable|integer|min:0',
            'score_visiteur' => 'nullable|integer|min:0',
            'statut' => 'required|in:planifié,en_cours,terminé,annulé',
            'commentaires' => 'nullable|string'
        ]);

        Game::create($request->all());

        return redirect()->route('admin.games.index')
            ->with('success', 'Match créé avec succès.');
    }

    public function show($id)
    {
        $game = Game::with(['competition', 'equipeDomicile', 'equipeVisiteur'])->findOrFail($id);
        return view('admin.games.show', compact('game'));
    }

    public function edit($id)
    {
        $game = Game::findOrFail($id);
        $competitions = Competition::active()->get();
        $equipes = Equipe::all();
        
        return view('admin.games.edit', compact('game', 'competitions', 'equipes'));
    }

    public function update(Request $request, $id)
    {
        $game = Game::findOrFail($id);

        $request->validate([
            'date_match' => 'required|date',
            'heure' => 'required',
            'stade' => 'required|string|max:255',
            'ville' => 'required|string|max:255',
            'competition_id' => 'required|exists:competitions,id',
            'equipe_domicile_id' => 'required|exists:equipes,id',
            'equipe_visiteur_id' => 'required|exists:equipes,id|different:equipe_domicile_id',
            'score_domicile' => 'nullable|integer|min:0',
            'score_visiteur' => 'nullable|integer|min:0',
            'statut' => 'required|in:planifié,en_cours,terminé,annulé',
            'commentaires' => 'nullable|string'
        ]);

        $game->update($request->all());

        return redirect()->route('admin.games.index')
            ->with('success', 'Match mis à jour avec succès.');
    }

    public function destroy($id)
    {
        $game = Game::findOrFail($id);
        $game->delete();

        return redirect()->route('admin.games.index')
            ->with('success', 'Match supprimé avec succès.');
    }
}