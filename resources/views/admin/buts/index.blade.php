@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Header avec navigation -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.index') }}">Matches</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.games.show', $game->id) }}">Match #{{ $game->id }}</a></li>
                    <li class="breadcrumb-item active">Gestion des buts</li>
                </ol>
            </nav>
            <h1 class="h2 mb-0">⚽ Gestion des buts</h1>
            <p class="text-muted">Match: {{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</p>
        </div>
        <div>
            <a href="{{ route('admin.games.show', $game->id) }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Retour au match
            </a>
        </div>
    </div>

    <!-- Carte de score -->
    <div class="row mb-4">
        <div class="col-md-8 mx-auto">
            <div class="card bg-light">
                <div class="card-body text-center p-4">
                    <div class="row align-items-center">
                        <div class="col-5">
                            <div class="d-flex align-items-center justify-content-end">
                                @if($game->equipeDomicile->logo)
                                    <img src="{{ asset('storage/' . $game->equipeDomicile->logo) }}" 
                                         alt="{{ $game->equipeDomicile->nom }}" 
                                         class="rounded me-3" style="width: 50px; height: 50px; object-fit: cover;">
                                @endif
                                <div class="text-end">
                                    <h5 class="mb-1">{{ $game->equipeDomicile->nom }}</h5>
                                    <small class="text-muted">{{ $game->equipeDomicile->ville }}</small>
                                </div>
                            </div>
                        </div>
                        
                        <div class="col-2">
                            <div class="score-display">
                                <span class="display-4 fw-bold text-primary">{{ $game->score_domicile }}</span>
                                <span class="display-4 fw-bold mx-2">-</span>
                                <span class="display-4 fw-bold text-primary">{{ $game->score_visiteur }}</span>
                            </div>
                        </div>
                        
                        <div class="col-5">
                            <div class="d-flex align-items-center justify-content-start">
                                <div class="text-start">
                                    <h5 class="mb-1">{{ $game->equipeVisiteur->nom }}</h5>
                                    <small class="text-muted">{{ $game->equipeVisiteur->ville }}</small>
                                </div>
                                @if($game->equipeVisiteur->logo)
                                    <img src="{{ asset('storage/' . $game->equipeVisiteur->logo) }}" 
                                         alt="{{ $game->equipeVisiteur->nom }}" 
                                         class="rounded ms-3" style="width: 50px; height: 50px; object-fit: cover;">
                                @endif
                            </div>
                        </div>
                    </div>
                    
                    <div class="mt-3">
                        <span class="badge bg-info">
                            {{ $game->date_match->format('d/m/Y') }} à {{ $game->heure }}
                        </span>
                        <span class="badge bg-secondary ms-2">
                            {{ $game->competition->nom }}
                        </span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Statistiques des buts -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total de buts</h6>
                    <h3 class="text-primary">{{ $game->buts->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Buts {{ $game->equipeDomicile->nom }}</h6>
                    <h3 class="text-success">{{ $game->buts->where('equipe_id', $game->equipe_domicile_id)->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Buts {{ $game->equipeVisiteur->nom }}</h6>
                    <h3 class="text-success">{{ $game->buts->where('equipe_id', $game->equipe_visiteur_id)->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions principales -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.buts.create', $game->id) }}" class="btn btn-success btn-lg">
                            <i class="fas fa-plus-circle"></i> Ajouter un but
                        </a>
                        <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning btn-lg">
                            <i class="fas fa-edit"></i> Modifier le match
                        </a>
                        <a href="{{ route('admin.games.show', $game->id) }}" class="btn btn-info btn-lg">
                            <i class="fas fa-eye"></i> Voir le match
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Liste détaillée des buts -->
    <div class="card">
        <div class="card-header d-flex justify-content-between align-items-center">
            <h5 class="mb-0">📋 Liste des buts</h5>
            <span class="badge bg-primary">{{ $game->buts->count() }} but(s)</span>
        </div>
        <div class="card-body">
            @if($game->buts->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover">
                        <thead class="table-light">
                            <tr>
                                <th>Minute</th>
                                <th>Joueur</th>
                                <th>Équipe</th>
                                <th>Type</th>
                                <th>Description</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($game->buts->sortBy('minute') as $but)
                                <tr>
                                    <td>
                                        <span class="badge bg-primary fs-6">{{ $but->minute }}'</span>
                                    </td>
                                    <td>
                                        <div class="d-flex align-items-center">
                                            @if($but->joueur->photo)
                                                <img src="{{ $but->joueur->photo_url }}" 
                                                     alt="{{ $but->joueur->prenom }} {{ $but->joueur->nom }}" 
                                                     class="rounded me-2" 
                                                     style="width: 40px; height: 40px; object-fit: cover;">
                                            @endif
                                            <div>
                                                <strong>{{ $but->joueur->prenom }} {{ $but->joueur->nom }}</strong>
                                                <br>
                                                <small class="text-muted">#{{ $but->joueur->numero }}</small>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $but->equipe->nom }}</span>
                                    </td>
                                    <td>
                                        @if($but->type === 'normal')
                                            <span class="badge bg-success">Normal</span>
                                        @elseif($but->type === 'penalty')
                                            <span class="badge bg-warning text-dark">Pénalty</span>
                                        @else
                                            <span class="badge bg-danger">CSC</span>
                                        @endif
                                    </td>
                                    <td>
                                        <small class="text-muted">{{ $but->description ?? 'Aucune description' }}</small>
                                    </td>
                                    <td>
                                        <div class="btn-group btn-group-sm">
                                            <a href="{{ route('admin.buts.edit', ['gameId' => $game->id, 'butId' => $but->id]) }}" 
                                               class="btn btn-outline-primary" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.buts.destroy', ['gameId' => $game->id, 'butId' => $but->id]) }}" 
                                                  method="POST" class="d-inline">
                                                @csrf @method('DELETE')
                                                <button type="submit" class="btn btn-outline-danger" 
                                                        onclick="return confirm('Supprimer ce but?')" title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- Résumé par équipe -->
                <div class="row mt-4">
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Buts - {{ $game->equipeDomicile->nom }}</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $butsDomicile = $game->buts->where('equipe_id', $game->equipe_domicile_id);
                                @endphp
                                @if($butsDomicile->count() > 0)
                                    <ul class="list-group list-group-flush">
                                        @foreach($butsDomicile->sortBy('minute') as $but)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge bg-primary me-2">{{ $but->minute }}'</span>
                                                    {{ $but->joueur->prenom }} {{ $but->joueur->nom }}
                                                    @if($but->type !== 'normal')
                                                        <small class="text-muted">({{ $but->type === 'penalty' ? 'Pénalty' : 'CSC' }})</small>
                                                    @endif
                                                </div>
                                                <small class="text-muted">{{ $but->description }}</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">Aucun but</p>
                                @endif
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="card">
                            <div class="card-header">
                                <h6 class="mb-0">Buts - {{ $game->equipeVisiteur->nom }}</h6>
                            </div>
                            <div class="card-body">
                                @php
                                    $butsVisiteur = $game->buts->where('equipe_id', $game->equipe_visiteur_id);
                                @endphp
                                @if($butsVisiteur->count() > 0)
                                    <ul class="list-group list-group-flush">
                                        @foreach($butsVisiteur->sortBy('minute') as $but)
                                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                                <div>
                                                    <span class="badge bg-primary me-2">{{ $but->minute }}'</span>
                                                    {{ $but->joueur->prenom }} {{ $but->joueur->nom }}
                                                    @if($but->type !== 'normal')
                                                        <small class="text-muted">({{ $but->type === 'penalty' ? 'Pénalty' : 'CSC' }})</small>
                                                    @endif
                                                </div>
                                                <small class="text-muted">{{ $but->description }}</small>
                                            </li>
                                        @endforeach
                                    </ul>
                                @else
                                    <p class="text-muted">Aucun but</p>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

            @else
                <div class="text-center py-5">
                    <i class="fas fa-futbol fa-4x text-muted mb-3"></i>
                    <h4 class="text-muted">Aucun but enregistré</h4>
                    <p class="text-muted">Commencez par ajouter le premier but de ce match.</p>
                    <a href="{{ route('admin.buts.create', $game->id) }}" class="btn btn-success btn-lg">
                        <i class="fas fa-plus"></i> Ajouter le premier but
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

<style>
.score-display {
    background: linear-gradient(135deg, #f8f9fa, #e9ecef);
    padding: 1rem;
    border-radius: 15px;
    border: 3px solid #dee2e6;
}

.card {
    border: none;
    border-radius: 15px;
    box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1);
}

.table th {
    border-top: none;
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    color: #6c757d;
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 0.5rem;
}

.btn-group .btn {
    border-radius: 8px;
}

.list-group-item {
    border: none;
    border-bottom: 1px solid #f8f9fa;
}

.list-group-item:last-child {
    border-bottom: none;
}
</style>
@endsection