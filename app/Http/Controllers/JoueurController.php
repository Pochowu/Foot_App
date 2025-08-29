<?php

namespace App\Http\Controllers;

use App\Models\Joueur;
use App\Models\Equipe;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class JoueurController extends Controller
{
    // Administration - Liste des joueurs d'une équipe
    public function index($equipeId)
    {
        $equipe = Equipe::with('joueurs')->findOrFail($equipeId);
        return view('admin.joueurs.index', compact('equipe'));
    }

    // Administration - Formulaire d'ajout de joueur
    public function create($equipeId)
    {
        $equipe = Equipe::findOrFail($equipeId);
        return view('admin.joueurs.create', compact('equipe'));
    }

    // Administration - Stocker un nouveau joueur
    public function store(Request $request, $equipeId)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero' => 'required|integer|min:1|max:99',
            'poste' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $data = $request->all();

        if ($request->hasFile('photo')) {
            $data['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        $data['equipe_id'] = $equipeId;

        Joueur::create($data);

        return redirect()->route('admin.joueurs.index', $equipeId)
            ->with('success', 'Joueur ajouté avec succès.');
    }

    // Administration - Formulaire d'édition de joueur
    public function edit($equipeId, $joueurId)
    {
        $equipe = Equipe::findOrFail($equipeId);
        $joueur = Joueur::findOrFail($joueurId);
        return view('admin.joueurs.edit', compact('equipe', 'joueur'));
    }

    // Administration - Mettre à jour un joueur
    public function update(Request $request, $equipeId, $joueurId)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'prenom' => 'required|string|max:255',
            'numero' => 'required|integer|min:1|max:99',
            'poste' => 'required|string|max:255',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048'
        ]);

        $joueur = Joueur::findOrFail($joueurId);
        $data = $request->all();

        if ($request->hasFile('photo')) {
            // Supprimer l'ancienne photo
            if ($joueur->photo) {
                Storage::disk('public')->delete($joueur->photo);
            }
            $data['photo'] = $request->file('photo')->store('joueurs', 'public');
        }

        $joueur->update($data);

        return redirect()->route('admin.joueurs.index', $equipeId)
            ->with('success', 'Joueur modifié avec succès.');
    }

    // Administration - Supprimer un joueur
    public function destroy($equipeId, $joueurId)
    {
        $joueur = Joueur::findOrFail($joueurId);
        
        // Supprimer la photo
        if ($joueur->photo) {
            Storage::disk('public')->delete($joueur->photo);
        }
        
        $joueur->delete();

        return redirect()->route('admin.joueurs.index', $equipeId)
            ->with('success', 'Joueur supprimé avec succès.');
    }

    // Administration - Détails d'un joueur
    public function show($equipeId, $joueurId)
    {
        $equipe = Equipe::findOrFail($equipeId);
        $joueur = Joueur::findOrFail($joueurId);
        return view('admin.joueurs.show', compact('equipe', 'joueur'));
    }
}