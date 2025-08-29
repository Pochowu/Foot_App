<?php

namespace App\Http\Controllers;

use App\Models\Equipe;
use App\Models\Joueur;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class EquipeController extends Controller
{
    // Page d'accueil publique
    public function index()
    {
        $equipes = Equipe::withCount('joueurs')->get();
        return view('visiteur.equipes.index', compact('equipes'));
    }

    // Détails d'une équipe (public)
    public function show($id)
    {
        $equipe = Equipe::with('joueurs')->findOrFail($id);
        return view('visiteur.equipes.show', compact('equipe'));
    }

    public function adminShow($id)
    {
        $equipe = Equipe::with('joueurs')->findOrFail($id);
        return view('admin.equipes.show', compact('equipe'));
    }


    // Administration - Liste des équipes
    public function adminIndex()
    {
        $equipes = Equipe::withCount('joueurs')->get();
        return view('admin.equipes.index', compact('equipes'));
    }

    // Administration - Formulaire de création
    public function create()
    {
        return view('admin.equipes.create');
    }

    // Administration - Stocker une nouvelle équipe
    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'coach' => 'required|string|max:255',
            'ville' => 'required|string|max:255'
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        Equipe::create($data);

        return redirect()->route('admin.equipes.index')
            ->with('success', 'Équipe créée avec succès.');
    }

    // Administration - Formulaire d'édition
    public function edit($id)
    {
        $equipe = Equipe::findOrFail($id);
        return view('admin.equipes.edit', compact('equipe'));
    }

    // Administration - Mettre à jour une équipe
    public function update(Request $request, $id)
    {
        $equipe = Equipe::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'coach' => 'required|string|max:255',
            'ville' => 'required|string|max:255'
        ]);

        $data = $request->all();

        if ($request->hasFile('logo')) {
            if ($equipe->logo) {
                Storage::disk('public')->delete($equipe->logo);
            }
            $data['logo'] = $request->file('logo')->store('logos', 'public');
        }

        $equipe->update($data);

        return redirect()->route('admin.equipes.index')
            ->with('success', 'Équipe mise à jour avec succès.');
    }

    // Administration - Supprimer une équipe
    public function destroy($id)
    {
        $equipe = Equipe::findOrFail($id);

        if ($equipe->logo) {
            Storage::disk('public')->delete($equipe->logo);
        }

        $equipe->delete();

        return redirect()->route('admin.equipes.index')
            ->with('success', 'Équipe supprimée avec succès.');
    }
}