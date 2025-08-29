@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails de la compétition: {{ $competition->nom }}</h1>
        <div>
            <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">← Retour</a>
            <a href="{{ route('admin.games.create') }}?competition={{ $competition->id }}" class="btn btn-success">+ Ajouter Match</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <div class="card-header text-center">
                    @if($competition->logo)
                        <img src="{{ $competition->logo_url }}" alt="{{ $competition->nom }}" class="img-fluid" style="max-height: 120px;">
                    @endif
                </div>
                <div class="card-body text-center">
                    <h4>{{ $competition->nom }}</h4>
                    <p>
                        <strong>Type:</strong> 
                        @if($competition->type === 'league') Ligue @endif
                        @if($competition->type === 'cup') Coupe @endif
                        @if($competition->type === 'tournament') Tournoi @endif
                        <br>
                        <strong>Pays:</strong> {{ $competition->pays ?? 'International' }}<br>
                        <strong>Saison:</strong> {{ $competition->saison }}/{{ $competition->saison + 1 }}<br>
                        <strong>Matches:</strong> {{ $competition->games->count() }}<br>
                        <span class="badge bg-{{ $competition->active ? 'success' : 'secondary' }}">
                            {{ $competition->active ? 'Active' : 'Inactive' }}
                        </span>
                    </p>
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.competitions.edit', $competition->id) }}" class="btn btn-warning btn-sm">
                            Modifier
                        </a>
                        <a href="{{ route('admin.games.create') }}?competition={{ $competition->id }}" class="btn btn-primary btn-sm">
                            + Match
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Matches de la compétition</h5>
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
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($competition->games as $game)
                                        <tr>
                                            <td>{{ $game->date_match->format('d/m/Y') }}<br>{{ $game->heure }}</td>
                                            <td>
                                                {{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}
                                            </td>
                                            <td>
                                                @if($game->statut === 'terminé')
                                                    {{ $game->score_domicile }} - {{ $game->score_visiteur }}
                                                @else
                                                    VS
                                                @endif
                                            </td>
                                            <td>{{ $game->stade }}</td>
                                            <td>
                                                <span class="badge bg-{{ $game->statut === 'terminé' ? 'success' : ($game->statut === 'en_cours' ? 'warning' : 'info') }}">
                                                    {{ ucfirst($game->statut) }}
                                                </span>
                                            </td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('admin.games.show', $game->id) }}" class="btn btn-info btn-sm">
                                                        Voir
                                                    </a>
                                                    <a href="{{ route('admin.games.edit', $game->id) }}" class="btn btn-warning btn-sm">
                                                        Modifier
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="alert alert-info text-center">
                            <h5>Aucun match dans cette compétition</h5>
                            <p>Commencez par ajouter le premier match !</p>
                            <a href="{{ route('admin.games.create') }}?competition={{ $competition->id }}" class="btn btn-primary">
                                + Ajouter un match
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection