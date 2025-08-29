<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Game extends Model
{
    use HasFactory;

    protected $fillable = [
        'date_match',
        'heure',
        'stade',
        'ville',
        'score_domicile',
        'score_visiteur',
        'statut',
        'commentaires',
        'competition_id',
        'equipe_domicile_id',
        'equipe_visiteur_id'
    ];

    // REMPLACER protected $dates = ['date_match'];
    // PAR protected $casts = ['date_match' => 'date'];
    protected $casts = [
        'date_match' => 'date', // Laravel convertira automatiquement en objet Carbon (date seulement)
    ];

    public function competition(): BelongsTo
    {
        // Assurez-vous d'avoir bien importé Competition::class
        // use App\Models\Competition;
        return $this->belongsTo(Competition::class);
    }

    public function equipeDomicile(): BelongsTo
    {
        // Assurez-vous d'avoir bien importé Equipe::class
        // use App\Models\Equipe;
        return $this->belongsTo(Equipe::class, 'equipe_domicile_id');
    }

    public function equipeVisiteur(): BelongsTo
    {
        // Assurez-vous d'avoir bien importé Equipe::class
        // use App\Models\Equipe;
        return $this->belongsTo(Equipe::class, 'equipe_visiteur_id');
    }

    // Accesseur pour le résultat
    public function getResultatAttribute()
    {
        if ($this->statut !== 'terminé') {
            return 'À venir';
        }

        if ($this->score_domicile === null || $this->score_visiteur === null) {
            return 'Score non défini'; // Si les scores peuvent être nuls même si le match est terminé
        }

        if ($this->score_domicile === $this->score_visiteur) {
            return 'Match nul';
        }

        return $this->score_domicile > $this->score_visiteur ?
                    'Victoire ' . ($this->equipeDomicile ? $this->equipeDomicile->nom : 'Équipe Domicile') :
                    'Victoire ' . ($this->equipeVisiteur ? $this->equipeVisiteur->nom : 'Équipe Visiteur');
    }

    // Vérifie si le match est à venir
    public function getEstAVenirAttribute()
    {
        return $this->statut === 'planifié';
    }

    // Vérifie si le match est en cours
    public function getEstEnCoursAttribute()
    {
        return $this->statut === 'en_cours';
    }

    public function buts()
{
    return $this->hasMany(But::class);
}

public function butsDomicile()
{
    return $this->hasMany(But::class)->where('equipe_id', $this->equipe_domicile_id);
}

public function butsVisiteur()
{
    return $this->hasMany(But::class)->where('equipe_id', $this->equipe_visiteur_id);
}
}