@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des Compétitions</h1>
        <a href="{{ route('admin.competitions.create') }}" class="btn btn-success">Nouvelle Compétition</a>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">← Retour</a>

    </div>

    <div class="row">
        @foreach($competitions as $competition)
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <div class="card-header text-center">
                        @if($competition->logo)
                            <img src="{{ $competition->logo_url }}" alt="{{ $competition->nom }}" class="img-fluid" style="max-height: 80px;">
                        @endif
                    </div>
                    <div class="card-body text-center">
                        <h5 class="card-title">{{ $competition->nom }}</h5>
                        <p class="card-text">
                            <strong>Type:</strong> 
                            @if($competition->type === 'league') Ligue @endif
                            @if($competition->type === 'cup') Coupe @endif
                            @if($competition->type === 'tournament') Tournoi @endif
                            <br>
                            <strong>Pays:</strong> {{ $competition->pays ?? 'International' }}<br>
                            <strong>Saison:</strong> {{ $competition->saison }}/{{ $competition->saison + 1 }}<br>
                            <strong>Matches:</strong> {{ $competition->games_count }}<br>
                            <span class="badge bg-{{ $competition->active ? 'success' : 'secondary' }}">
                                {{ $competition->active ? 'Active' : 'Inactive' }}
                            </span>
                        </p>
                    </div>
                    <div class="card-footer">
                        <div class="d-flex flex-column gap-2">
                            <a href="{{ route('admin.competitions.show', $competition->id) }}" class="btn btn-info btn-sm">
                                Voir détails
                            </a>
                            <a href="{{ route('admin.competitions.edit', $competition->id) }}" class="btn btn-warning btn-sm">
                                Modifier
                            </a>
                            <a href="{{ route('admin.games.create') }}?competition={{ $competition->id }}" class="btn btn-primary btn-sm">
                                + Ajouter Match
                            </a>
                            <form action="{{ route('admin.competitions.destroy', $competition->id) }}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100" onclick="return confirm('Êtes-vous sûr ?')">
                                    Supprimer
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
        @endforeach
    </div>

    @if($competitions->isEmpty())
        <div class="alert alert-info text-center">
            <h4>Aucune compétition créée</h4>
            <p>Commencez par créer votre première compétition !</p>
            <a href="{{ route('admin.competitions.create') }}" class="btn btn-primary">
                + Créer une compétition
            </a>
        </div>
    @endif
@endsection