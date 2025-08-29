@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('games.index') }}">Matches</a></li>
                        <li class="breadcrumb-item active">Détail du match</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8 mx-auto">
                <div class="card">
                    <div class="card-header text-center">
                        <h3 class="mb-0">Détail du Match</h3>
                    </div>
                    <div class="card-body">
                        <div class="text-center mb-4">
                            <h2>{{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</h2>
                            @if($game->statut === 'terminé')
                                <h1 class="display-4">{{ $game->score_domicile }} - {{ $game->score_visiteur }}</h1>
                                <span class="badge bg-success fs-6">Terminé</span>
                            @else
                                <h3 class="text-muted">VS</h3>
                                <span class="badge bg-{{ $game->statut === 'en_cours' ? 'warning' : 'info' }} fs-6">
                                    {{ ucfirst($game->statut) }}
                                </span>
                            @endif
                        </div>

                        <div class="row text-center mb-4">
                            <div class="col-6">
                                @if($game->equipeDomicile->logo)
                                    <img src="{{ asset('storage/' . $game->equipeDomicile->logo) }}" 
                                         alt="{{ $game->equipeDomicile->nom }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 100px;">
                                @endif
                                <h5 class="mt-2">{{ $game->equipeDomicile->nom }}</h5>
                                <small class="text-muted">{{ $game->equipeDomicile->ville }}</small>
                            </div>
                            <div class="col-6">
                                @if($game->equipeVisiteur->logo)
                                    <img src="{{ asset('storage/' . $game->equipeVisiteur->logo) }}" 
                                         alt="{{ $game->equipeVisiteur->nom }}" 
                                         class="img-fluid rounded" 
                                         style="max-height: 100px;">
                                @endif
                                <h5 class="mt-2">{{ $game->equipeVisiteur->nom }}</h5>
                                <small class="text-muted">{{ $game->equipeVisiteur->ville }}</small>
                            </div>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Informations du match</h6>
                                        <p><strong>Compétition:</strong> {{ $game->competition->nom }}</p>
                                        <p><strong>Date:</strong> {{ $game->date_match->format('d/m/Y') }}</p>
                                        <p><strong>Heure:</strong> {{ $game->heure }}</p>
                                        <p><strong>Stade:</strong> {{ $game->stade }}</p>
                                        <p><strong>Ville:</strong> {{ $game->ville }}</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="card">
                                    <div class="card-body">
                                        <h6>Équipes</h6>
                                        <p><strong>Coach domicile:</strong> {{ $game->equipeDomicile->coach }}</p>
                                        <p><strong>Coach visiteur:</strong> {{ $game->equipeVisiteur->coach }}</p>
                                        <p><strong>Joueurs domicile:</strong> {{ $game->equipeDomicile->joueurs->count() }}</p>
                                        <p><strong>Joueurs visiteur:</strong> {{ $game->equipeVisiteur->joueurs->count() }}</p>
                                    </div>
                                </div>
                            </div>
                        </div>

                        @if($game->commentaires)
                            <div class="card mt-3">
                                <div class="card-body">
                                    <h6>Commentaires</h6>
                                    <p>{{ $game->commentaires }}</p>
                                </div>
                            </div>
                        @endif
                    </div>
                    <div class="card-footer text-center">
                        <a href="{{ route('games.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left"></i> Retour aux matches
                        </a>
                        <a href="{{ route('competitions.show', $game->competition_id) }}" class="btn btn-info">
                            <i class="fas fa-trophy"></i> Voir la compétition
                        </a>
                    </div>
                </div>
            </div>
        </div>
        <!-- Section Buts -->
<div class="card mt-4">
    <div class="card-header">
        <h5 class="mb-0">⚽ Détail des buts</h5>
    </div>
    <div class="card-body">
        @if($game->buts->count() > 0)
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead>
                        <tr>
                            <th>Minute</th>
                            <th>Joueur</th>
                            <th>Équipe</th>
                            <th>Type</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($game->buts->sortBy('minute') as $but)
                            <tr>
                                <td class="fw-bold">{{ $but->minute }}'</td>
                                <td>{{ $but->joueur->prenom }} {{ $but->joueur->nom }}</td>
                                <td>{{ $but->equipe->nom }}</td>
                                <td>
                                    <span class="badge bg-{{ $but->type === 'normal' ? 'success' : ($but->type === 'penalty' ? 'warning' : 'danger') }}">
                                        {{ $but->type === 'normal' ? 'Normal' : ($but->type === 'penalty' ? 'Pénalty' : 'CSC') }}
                                    </span>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <p class="text-muted">Aucun but marqué dans ce match</p>
        @endif
    </div>
</div>
    </div>
@endsection