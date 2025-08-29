<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class But extends Model
{
    use HasFactory;

    protected $fillable = [
        'game_id',
        'joueur_id',
        'equipe_id',
        'minute',
        'type',
        'description'
    ];

    public function game(): BelongsTo
    {
        return $this->belongsTo(Game::class);
    }

    public function joueur(): BelongsTo
    {
        return $this->belongsTo(Joueur::class);
    }

    public function equipe(): BelongsTo
    {
        return $this->belongsTo(Equipe::class);
    }

    // Accesseur pour l'affichage de la minute
    public function getMinuteFormattedAttribute()
    {
        return $this->minute . "'";
    }

    // Scope pour les types de buts
    public function scopeNormal($query)
    {
        return $query->where('type', 'normal');
    }

    public function scopePenalty($query)
    {
        return $query->where('type', 'penalty');
    }

    public function scopeCsc($query)
    {
        return $query->where('type', 'csc');
    }
}