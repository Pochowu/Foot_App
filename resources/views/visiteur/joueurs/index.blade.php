@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Liste des Équipes</h1>
    
    <div class="row">
        @foreach($equipes as $equipe)
            <div class="col-md-4 mb-4">
                <div class="card">
                    @if($equipe->logo)
                        <img src="{{ asset('storage/' . $equipe->logo) }}" class="card-img-top" alt="{{ $equipe->nom }}" style="height: 200px; object-fit: cover;">
                    @endif
                    <div class="card-body">
                        <h5 class="card-title">{{ $equipe->nom }}</h5>
                        <p class="card-text">
                            <strong>Coach:</strong> {{ $equipe->coach }}<br>
                            <strong>Ville:</strong> {{ $equipe->ville }}<br>
                            <strong>Joueurs:</strong> {{ $equipe->nombre_joueurs }}
                        </p>
                        <a href="{{ route('equipes.show', $equipe->id) }}" class="btn btn-primary">Voir détails</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection