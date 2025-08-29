<?php

namespace App\Http\Controllers\Visiteur;

use App\Http\Controllers\Controller;
use App\Models\Competition;
use Illuminate\Http\Request;

class CompetitionController extends Controller
{
    /**
     * Display a listing of the competitions.
     */
    public function index()
    {
        // Récupérer uniquement les compétitions actives
        $competitions = Competition::withCount('games')
            ->where('active', true)
            ->orderBy('saison', 'desc')
            ->orderBy('nom')
            ->get();

        return view('visiteur.competitions.index', compact('competitions'));
    }

    /**
     * Display the specified competition.
     */
    public function show($id)
    {
        // Récupérer la compétition avec ses matches et les équipes
        $competition = Competition::with(['games' => function($query) {
            $query->with(['equipeDomicile', 'equipeVisiteur'])
                  ->orderBy('date_match', 'desc');
        }])->findOrFail($id);

        return view('visiteur.competitions.show', compact('competition'));
    }
}