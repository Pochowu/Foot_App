<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Competition extends Model
{
    use HasFactory;

    protected $fillable = [
        'nom',
        'type',
        'pays',
        'logo',
        'saison',
        'active'
    ];

    public function games(): HasMany
    {
        return $this->hasMany(Game::class);
    }

    // Accesseur pour l'URL du logo
    public function getLogoUrlAttribute()
    {
        return $this->logo ? asset('storage/' . $this->logo) : asset('images/default-competition.png');
    }

    // Scope pour les compétitions actives
    public function scopeActive($query)
    {
        return $query->where('active', true);
    }
}