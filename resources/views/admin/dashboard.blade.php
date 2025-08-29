@extends('layouts.app')

@section('content')
    <div class="row">
        <div class="col-md-12">
            <h1 class="mb-4">Tableau de Bord Administrateur</h1>
        </div>
    </div>

    <div class="row">
        <!-- Carte Équipes -->
        <div class="col-md-3 mb-4">
            <div class="card text-center bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-users fa-2x"></i></h5>
                    <h6 class="card-subtitle mb-2">Équipes</h6>
                    <p class="card-text fs-4">{{ App\Models\Equipe::count() }}</p>
                    <a href="{{ route('admin.equipes.index') }}" class="btn btn-light btn-sm">Gérer les équipes</a>
                </div>
            </div>
        </div>

        <!-- Carte Joueurs -->
        <div class="col-md-3 mb-4">
            <div class="card text-center bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-user fa-2x"></i></h5>
                    <h6 class="card-subtitle mb-2">Joueurs</h6>
                    <p class="card-text fs-4">{{ App\Models\Joueur::count() }}</p>
                    <a href="{{ route('admin.joueurs.index', 1) }}" class="btn btn-light btn-sm">Gérer les joueurs</a>
                </div>
            </div>
        </div>

        <!-- Carte Compétitions -->
        <div class="col-md-3 mb-4">
            <div class="card text-center bg-warning text-dark">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-trophy fa-2x"></i></h5>
                    <h6 class="card-subtitle mb-2">Compétitions</h6>
                    <p class="card-text fs-4">{{ App\Models\Competition::count() }}</p>
                    <a href="{{ route('admin.competitions.index') }}" class="btn btn-dark btn-sm">Gérer les compétitions</a>
                </div>
            </div>
        </div>

        <!-- Carte Matches -->
        <div class="col-md-3 mb-4">
            <div class="card text-center bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title"><i class="fas fa-calendar-alt fa-2x"></i></h5>
                    <h6 class="card-subtitle mb-2">Matches</h6>
                    <p class="card-text fs-4">{{ App\Models\Game::count() }}</p>
                    <a href="{{ route('admin.games.index') }}" class="btn btn-light btn-sm">Gérer les matches</a>
                </div>
            </div>
        </div>
    </div>

    <div class="row mt-4">
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Actions Rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-grid gap-2">
                        <a href="{{ route('admin.equipes.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Nouvelle Équipe
                        </a>
                        <a href="{{ route('admin.competitions.create') }}" class="btn btn-warning">
                            <i class="fas fa-trophy"></i> Nouvelle Compétition
                        </a>
                        <a href="{{ route('admin.games.create') }}" class="btn btn-info">
                            <i class="fas fa-calendar-plus"></i> Nouveau Match
                        </a>
                        <a href="{{ route('admin.joueurs.create', 1) }}" class="btn btn-success">
                            <i class="fas fa-user-plus"></i> Nouveau Joueur
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Derniers Matches</h5>
                </div>
                <div class="card-body">
                    @php
                        $latestGames = App\Models\Game::with(['equipeDomicile', 'equipeVisiteur', 'competition'])
                            ->orderBy('date_match', 'desc')
                            ->take(5)
                            ->get();
                    @endphp

                    @if($latestGames->count() > 0)
                        <div class="list-group">
                            @foreach($latestGames as $game)
                                <div class="list-group-item">
                                    <div class="d-flex justify-content-between">
                                        <div>
                                            <strong>{{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</strong>
                                            <br>
                                            <small class="text-muted">
                                                {{ $game->date_match->format('d/m/Y') }} - {{ $game->competition->nom }}
                                            </small>
                                        </div>
                                        <span class="badge bg-{{ $game->statut === 'terminé' ? 'success' : ($game->statut === 'en_cours' ? 'warning' : 'info') }}">
                                            {{ ucfirst($game->statut) }}
                                        </span>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted">Aucun match programmé</p>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection

@push('styles')
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
@endpush