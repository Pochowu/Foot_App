<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Joueur extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'prenom',
        'numero',
        'poste',
        'photo', // Ajout de la photo
        'equipe_id'
    ];

    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class);
    }

    // Accesseur pour l'URL complète de la photo
    public function getPhotoUrlAttribute()
    {
        return $this->photo ? asset('storage/' . $this->photo) : asset('images/default-player.jpg');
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