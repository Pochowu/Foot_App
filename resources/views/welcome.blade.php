@extends('layouts.app')

@section('content')
    <div class="hero-section text-center">
        <div class="container">
            <h1 class="display-4 fw-bold mb-4">Bienvenue sur SportManager</h1>
            <p class="lead mb-4">La plateforme complète de gestion des équipes sportives et compétitions</p>
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="row">
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light text-dark">
                                <div class="card-body">
                                    <i class="fas fa-users fa-3x mb-3 text-primary"></i>
                                    <h5>{{ App\Models\Equipe::count() }} Équipes</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light text-dark">
                                <div class="card-body">
                                    <i class="fas fa-trophy fa-3x mb-3 text-warning"></i>
                                    <h5>{{ App\Models\Competition::count() }} Compétitions</h5>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-4 mb-3">
                            <div class="card bg-light text-dark">
                                <div class="card-body">
                                    <i class="fas fa-calendar-alt fa-3x mb-3 text-info"></i>
                                    <h5>{{ App\Models\Game::count() }} Matches</h5>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="container py-5">
        <div class="row">
            <div class="col-md-6 mb-4">
                <div class="card card-hover h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-users fa-4x text-primary mb-3"></i>
                        <h3>Équipes</h3>
                        <p>Découvrez toutes nos équipes et leurs joueurs</p>
                        <a href="{{ route('equipes.index') }}" class="btn btn-primary">
                            Voir les équipes <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
            <div class="col-md-6 mb-4">
                <div class="card card-hover h-100">
                    <div class="card-body text-center">
                        <i class="fas fa-trophy fa-4x text-warning mb-3"></i>
                        <h3>Compétitions</h3>
                        <p>Suivez toutes les compétitions en cours</p>
                        <a href="{{ route('competitions.index') }}" class="btn btn-warning">
                            Voir les compétitions <i class="fas fa-arrow-right"></i>
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Prochains matches</h4>
                    </div>
                    <div class="card-body">
                        @php
                            $nextGames = App\Models\Game::with(['equipeDomicile', 'equipeVisiteur', 'competition'])
                                ->where('statut', 'planifié')
                                ->where('date_match', '>=', now())
                                ->orderBy('date_match', 'asc')
                                ->take(5)
                                ->get();
                        @endphp

                        @if($nextGames->count() > 0)
                            <div class="list-group">
                                @foreach($nextGames as $game)
                                    <div class="list-group-item">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</strong>
                                                <br>
                                                <small class="text-muted">
                                                    {{ $game->date_match->format('d/m/Y') }} à {{ $game->heure }} 
                                                    - {{ $game->competition->nom }}
                                                </small>
                                            </div>
                                            <span class="badge bg-info">À venir</span>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <p class="text-muted">Aucun match à venir</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection