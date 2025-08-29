<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Exécute les migrations (crée la table).
     */
    public function up(): void
    {
        Schema::create('games', function (Blueprint $table) {
            $table->id(); // Colonne d'identifiant auto-incrémenté (clé primaire)

            // Colonnes pour les informations générales du match
            $table->date('date_match'); // Date du match, basé sur protected $dates
            $table->time('heure'); // Heure du match (peut être datetime si fusionné avec date_match)
            $table->string('stade'); // Nom du stade
            $table->string('ville')->nullable(); // Ville du match (nullable pour flexibilité)
            $table->text('commentaires')->nullable(); // Commentaires sur le match (nullable pour flexibilité)

            // Colonnes pour les scores, nullable car non disponibles avant la fin du match
            $table->integer('score_domicile')->nullable(); // Score de l'équipe à domicile
            $table->integer('score_visiteur')->nullable(); // Score de l'équipe visiteuse

            // Statut du match (Enum avec les valeurs définies dans les accesseurs)
            // 'planifié' pour 'À venir', 'en_cours' pour 'En cours', 'terminé' pour 'Terminé'
            $table->enum('statut', ['planifié', 'en_cours', 'terminé'])->default('planifié');

            // Clé étrangère pour la compétition
            // Assurez-vous d'avoir une table 'competitions' et un modèle 'Competition'
            $table->foreignId('competition_id')->constrained('competitions')->onDelete('cascade');

            // Clés étrangères pour les équipes participantes
            // Assurez-vous d'avoir une table 'equipes' et un modèle 'Equipe'
            $table->foreignId('equipe_domicile_id')->constrained('equipes')->onDelete('cascade');
            $table->foreignId('equipe_visiteur_id')->constrained('equipes')->onDelete('cascade');

            $table->timestamps(); // Colonnes created_at et updated_at
        });
    }

    /**
     * Annule les migrations (supprime la table).
     */
    public function down(): void
    {
        Schema::dropIfExists('games');
    }
};
