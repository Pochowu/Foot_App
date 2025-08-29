<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Equipe extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'logo',
        'coach',
        'ville'
    ];

    public function joueurs(): HasMany
    {
        return $this->hasMany(Joueur::class);
    }

    // Accesseur pour le nombre de joueurs
    public function getNombreJoueursAttribute()
    {
        return $this->joueurs()->count();
    }

    public function gamesDomicile(): HasMany
{
    return $this->hasMany(Game::class, 'equipe_domicile_id');
}

public function gamesVisiteur(): HasMany
{
    return $this->hasMany(Game::class, 'equipe_visiteur_id');
}

// Tous les matches de l'équipe
public function games()
{
    return $this->gamesDomicile->merge($this->gamesVisiteur);
}

public function buts()
{
    return $this->hasMany(But::class);
}

public function getNombreButsAttribute()
{
    return $this->buts()->count();
}
}