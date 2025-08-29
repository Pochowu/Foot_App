@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row mb-4">
            <div class="col-12">
                <h1 class="text-center mb-4">Compétitions</h1>
                <p class="text-center lead">Découvrez toutes les compétitions en cours et à venir</p>
            </div>
        </div>

        <div class="row">
            @foreach($competitions as $competition)
                <div class="col-md-4 mb-4">
                    <div class="card card-hover h-100">
                        <div class="card-header text-center py-4">
                            @if($competition->logo)
                                <img src="{{ $competition->logo_url }}" alt="{{ $competition->nom }}" 
                                     class="img-fluid" style="max-height: 80px;">
                            @else
                                <i class="fas fa-trophy fa-3x text-warning"></i>
                            @endif
                        </div>
                        <div class="card-body text-center">
                            <h4 class="card-title">{{ $competition->nom }}</h4>
                            <p class="card-text">
                                <span class="badge bg-{{ $competition->type === 'league' ? 'primary' : ($competition->type === 'cup' ? 'success' : 'info') }}">
                                    @if($competition->type === 'league') Ligue @endif
                                    @if($competition->type === 'cup') Coupe @endif
                                    @if($competition->type === 'tournament') Tournoi @endif
                                </span>
                            </p>
                            <p class="card-text">
                                <i class="fas fa-map-marker-alt"></i> {{ $competition->pays ?? 'International' }}<br>
                                <i class="fas fa-calendar"></i> Saison {{ $competition->saison }}/{{ $competition->saison + 1 }}<br>
                                <i class="fas fa-gamepad"></i> {{ $competition->games_count }} matches
                            </p>
                        </div>
                        <div class="card-footer text-center">
                            <a href="{{ route('competitions.show', $competition->id) }}" class="btn btn-warning">
                                <i class="fas fa-eye"></i> Voir détails
                            </a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        @if($competitions->isEmpty())
            <div class="alert alert-info text-center">
                <h4>Aucune compétition disponible</h4>
                <p>Revenez plus tard pour découvrir nos compétitions.</p>
            </div>
        @endif
    </div>
@endsection