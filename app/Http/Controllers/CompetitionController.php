<?php

namespace App\Http\Controllers;

use App\Models\Competition;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class CompetitionController extends Controller
{
    public function index()
    {
        $competitions = Competition::withCount('games')->get();
        return view('admin.competitions.index', compact('competitions'));
    }

    public function create()
    {
        return view('admin.competitions.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:league,cup,tournament',
            'pays' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'saison' => 'required|integer|min:2000|max:2100',
            'active' => 'boolean'
        ]);

        $data = $request->all();
        $data['active'] = $request->has('active');

        if ($request->hasFile('logo')) {
            $data['logo'] = $request->file('logo')->store('competitions', 'public');
        }

        Competition::create($data);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Compétition créée avec succès.');
    }

    public function show($id)
    {
        $competition = Competition::with(['games' => function($query) {
            $query->with(['equipeDomicile', 'equipeVisiteur'])
                  ->orderBy('date_match', 'desc');
        }])->findOrFail($id);

        return view('admin.competitions.show', compact('competition'));
    }

    public function edit($id)
    {
        $competition = Competition::findOrFail($id);
        return view('admin.competitions.edit', compact('competition'));
    }

    public function update(Request $request, $id)
    {
        $competition = Competition::findOrFail($id);

        $request->validate([
            'nom' => 'required|string|max:255',
            'type' => 'required|in:league,cup,tournament',
            'pays' => 'nullable|string|max:255',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'saison' => 'required|integer|min:2000|max:2100',
            'active' => 'boolean'
        ]);

        $data = $request->all();
        $data['active'] = $request->has('active');

        if ($request->hasFile('logo')) {
            if ($competition->logo) {
                Storage::disk('public')->delete($competition->logo);
            }
            $data['logo'] = $request->file('logo')->store('competitions', 'public');
        }

        $competition->update($data);

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Compétition mise à jour avec succès.');
    }

    public function destroy($id)
    {
        $competition = Competition::findOrFail($id);

        if ($competition->logo) {
            Storage::disk('public')->delete($competition->logo);
        }

        $competition->delete();

        return redirect()->route('admin.competitions.index')
            ->with('success', 'Compétition supprimée avec succès.');
    }
}