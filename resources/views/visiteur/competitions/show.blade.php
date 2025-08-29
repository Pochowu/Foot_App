@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <nav aria-label="breadcrumb">
                    <ol class="breadcrumb">
                        <li class="breadcrumb-item"><a href="{{ route('competitions.index') }}">Compétitions</a></li>
                        <li class="breadcrumb-item active">{{ $competition->nom }}</li>
                    </ol>
                </nav>
            </div>
        </div>

        <div class="row">
            <div class="col-md-4">
                <div class="card mb-4">
                    <div class="card-header text-center py-4">
                        @if($competition->logo)
                            <img src="{{ $competition->logo_url }}" alt="{{ $competition->nom }}" 
                                 class="img-fluid" style="max-height: 120px;">
                        @else
                            <i class="fas fa-trophy fa-4x text-warning"></i>
                        @endif
                    </div>
                    <div class="card-body text-center">
                        <h3>{{ $competition->nom }}</h3>
                        <p>
                            <span class="badge bg-{{ $competition->type === 'league' ? 'primary' : ($competition->type === 'cup' ? 'success' : 'info') }} fs-6">
                                @if($competition->type === 'league') Ligue @endif
                                @if($competition->type === 'cup') Coupe @endif
                                @if($competition->type === 'tournament') Tournoi @endif
                            </span>
                        </p>
                        <p>
                            <i class="fas fa-map-marker-alt"></i> <strong>Pays:</strong> {{ $competition->pays ?? 'International' }}<br>
                            <i class="fas fa-calendar"></i> <strong>Saison:</strong> {{ $competition->saison }}/{{ $competition->saison + 1 }}<br>
                            <i class="fas fa-gamepad"></i> <strong>Matches:</strong> {{ $competition->games->count() }}
                        </p>
                    </div>
                </div>
            </div>

            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h4 class="mb-0">Matches de la compétition</h4>
                    </div>
                    <div class="card-body">
                        @if($competition->games->count() > 0)
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr>
                                            <th>Date</th>
                                            <th>Équipes</th>
                                            <th>Score</th>
                                            <th>Stade</th>
                                            <th>Statut</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($competition->games->sortBy('date_match') as $game)
                                            <tr>
                                                <td>
                                                    {{ $game->date_match->format('d/m/Y') }}<br>
                                                    <small>{{ $game->heure }}</small>
                                                </td>
                                                <td>
                                                    <strong>{{ $game->equipeDomicile->nom }}</strong> vs<br>
                                                    <strong>{{ $game->equipeVisiteur->nom }}</strong>
                                                </td>
                                                <td>
                                                    @if($game->statut === 'terminé')
                                                        <span class="fs-5">{{ $game->score_domicile }} - {{ $game->score_visiteur }}</span>
                                                    @else
                                                        <span class="text-muted">VS</span>
                                                    @endif
                                                </td>
                                                <td>{{ $game->stade }}<br><small>{{ $game->ville }}</small></td>
                                                <td>
                                                    <span class="badge bg-{{ $game->statut === 'terminé' ? 'success' : ($game->statut === 'en_cours' ? 'warning' : 'info') }}">
                                                        {{ ucfirst($game->statut) }}
                                                    </span>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <div class="alert alert-info text-center">
                                <h5>Aucun match dans cette compétition</h5>
                                <p>Les matches seront bientôt programmés.</p>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection