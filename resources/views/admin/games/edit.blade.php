@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier le Match</h1>
        <a href="{{ route('admin.games.show', $game->id) }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ route('admin.games.update', $game->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informations du match</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="competition_id" class="form-label">Compétition *</label>
                            <select class="form-select" id="competition_id" name="competition_id" required>
                                @foreach($competitions as $competition)
                                    <option value="{{ $competition->id }}" {{ $game->competition_id == $competition->id ? 'selected' : '' }}>
                                        {{ $competition->nom }} ({{ $competition->saison }}/{{ $competition->saison + 1 }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="date_match" class="form-label">Date du match *</label>
                            <input type="date" class="form-control" id="date_match" name="date_match" 
                                   value="{{ old('date_match', $game->date_match->format('Y-m-d')) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="heure" class="form-label">Heure *</label>
                            <input type="time" class="form-control" id="heure" name="heure" 
                                   value="{{ old('heure', $game->heure) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut *</label>
                            <select class="form-select" id="statut" name="statut" required>
                                <option value="planifié" {{ $game->statut == 'planifié' ? 'selected' : '' }}>Planifié</option>
                                <option value="en_cours" {{ $game->statut == 'en_cours' ? 'selected' : '' }}>En cours</option>
                                <option value="terminé" {{ $game->statut == 'terminé' ? 'selected' : '' }}>Terminé</option>
                                <option value="annulé" {{ $game->statut == 'annulé' ? 'selected' : '' }}>Annulé</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Équipes</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="equipe_domicile_id" class="form-label">Équipe à domicile *</label>
                            <select class="form-select" id="equipe_domicile_id" name="equipe_domicile_id" required>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}" {{ $game->equipe_domicile_id == $equipe->id ? 'selected' : '' }}>
                                        {{ $equipe->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="equipe_visiteur_id" class="form-label">Équipe visiteur *</label>
                            <select class="form-select" id="equipe_visiteur_id" name="equipe_visiteur_id" required>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}" {{ $game->equipe_visiteur_id == $equipe->id ? 'selected' : '' }}>
                                        {{ $equipe->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label for="score_domicile" class="form-label">Score domicile</label>
                                <input type="number" class="form-control" id="score_domicile" name="score_domicile" 
                                       value="{{ old('score_domicile', $game->score_domicile) }}" min="0">
                            </div>
                            <div class="col-md-6">
                                <label for="score_visiteur" class="form-label">Score visiteur</label>
                                <input type="number" class="form-control" id="score_visiteur" name="score_visiteur" 
                                       value="{{ old('score_visiteur', $game->score_visiteur) }}" min="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Lieu</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="stade" class="form-label">Stade *</label>
                            <input type="text" class="form-control" id="stade" name="stade" 
                                   value="{{ old('stade', $game->stade) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville *</label>
                            <input type="text" class="form-control" id="ville" name="ville" 
                                   value="{{ old('ville', $game->ville) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="commentaires" class="form-label">Commentaires</label>
                            <textarea class="form-control" id="commentaires" name="commentaires" rows="3">{{ old('commentaires', $game->commentaires) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Modifier le match</button>
        <a href="{{ route('admin.games.show', $game->id) }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection