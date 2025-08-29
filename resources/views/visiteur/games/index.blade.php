@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-center mb-4">Matches</h1>
                <p class="text-center lead">Tous les matches programmés et résultats</p>
            </div>
        </div>

        <div class="card">
            <div class="card-body">
                @if($games->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Date/Heure</th>
                                    <th>Compétition</th>
                                    <th>Équipes</th>
                                    <th>Score</th>
                                    <th>Stade</th>
                                    <th>Statut</th>
                                    <th>Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($games as $game)
                                    <tr>
                                        <td>
                                            {{ $game->date_match->format('d/m/Y') }}<br>
                                            <small>{{ $game->heure }}</small>
                                        </td>
                                        <td>{{ $game->competition->nom }}</td>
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
                                        <td>
                                            <a href="{{ route('games.show', $game->id) }}" class="btn btn-info btn-sm">
                                                Voir
                                            </a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>

                    <div class="d-flex justify-content-center mt-4">
                        {{ $games->links() }}
                    </div>
                @else
                    <div class="alert alert-info text-center">
                        <h5>Aucun match programmé</h5>
                        <p>Revenez plus tard pour découvrir les matches.</p>
                    </div>
                @endif
            </div>
        </div>
    </div>
@endsection