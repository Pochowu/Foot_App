@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails du Match</h1>
        <div>
            <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">← Retour</a>
            <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning">Modifier</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Informations du match</h5>
                </div>
                <div class="card-body">
                    <div class="text-center mb-4">
                        <h3>{{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</h3>
                        @if($game->statut === 'terminé')
                            <h1 class="display-4">{{ $game->score_domicile }} - {{ $game->score_visiteur }}</h1>
                            <span class="badge bg-success fs-6">{{ $game->resultat }}</span>
                        @else
                            <h2 class="text-muted">VS</h2>
                            <span class="badge bg-{{ $game->statut === 'en_cours' ? 'warning' : 'info' }} fs-6">
                                {{ ucfirst($game->statut) }}
                            </span>
                        @endif
                    </div>

                    <div class="row">
                        <div class="col-6 text-center">
                            @if($game->equipeDomicile->logo)
                                <img src="{{ asset('storage/' . $game->equipeDomicile->logo) }}" alt="{{ $game->equipeDomicile->nom }}" class="img-fluid" style="max-height: 100px;">
                            @endif
                            <h5 class="mt-2">{{ $game->equipeDomicile->nom }}</h5>
                        </div>
                        <div class="col-6 text-center">
                            @if($game->equipeVisiteur->logo)
                                <img src="{{ asset('storage/' . $game->equipeVisiteur->logo) }}" alt="{{ $game->equipeVisiteur->nom }}" class="img-fluid" style="max-height: 100px;">
                            @endif
                            <h5 class="mt-2">{{ $game->equipeVisiteur->nom }}</h5>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0">Détails</h5>
                </div>
                <div class="card-body">
                    <p><strong>Compétition:</strong> {{ $game->competition->nom }}</p>
                    <p><strong>Date:</strong> {{ $game->date_match->format('d/m/Y') }}</p>
                    <p><strong>Heure:</strong> {{ $game->heure }}</p>
                    <p><strong>Stade:</strong> {{ $game->stade }}</p>
                    <p><strong>Ville:</strong> {{ $game->ville }}</p>
                    <p><strong>Statut:</strong> 
                        <span class="badge bg-{{ $game->statut === 'terminé' ? 'success' : ($game->statut === 'en_cours' ? 'warning' : 'info') }}">
                            {{ ucfirst($game->statut) }}
                        </span>
                    </p>
                    
                    @if($game->commentaires)
                        <p><strong>Commentaires:</strong><br>{{ $game->commentaires }}</p>
                    @endif
                </div>
            </div>

            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning">
                            Modifier le match
                        </a>
                        <a href="{{ route('admin.competitions.show', $game->competition_id) }}" class="btn btn-info">
                            Voir la compétition
                        </a>
                        <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger w-100" onclick="return confirm('Êtes-vous sûr ?')">
                                Supprimer le match
                            </button>
                        </form>
                    </div>
                </div>
            </div>
            <div class="card-footer">
                <div class="d-flex gap-2 justify-content-center">
                    <a href="{{ route('admin.buts.index', $game->id) }}" class="btn btn-primary">
                        <i class="fas fa-futbol"></i> Gérer les buts
                    </a>
                    <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning">
                        <i class="fas fa-edit"></i> Modifier
                    </a>
                    <a href="{{ route('admin.buts.create', $game->id) }}" class="btn btn-success">
                        <i class="fas fa-plus"></i> Ajouter un but
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection