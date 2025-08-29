@extends('layouts.app')

@section('content')
    <div class="card mb-4">
        <div class="card-header">
            <h2>{{ $equipe->nom }}</h2>
        </div>
        <div class="card-body">
            <div class="row">
                @if($equipe->logo)
                    <div class="col-md-4">
                        <img src="{{ asset('storage/' . $equipe->logo) }}" alt="{{ $equipe->nom }}" class="img-fluid rounded">
                    </div>
                @endif
                <div class="col-md-8">
                    <p><strong>Coach:</strong> {{ $equipe->coach }}</p>
                    <p><strong>Ville:</strong> {{ $equipe->ville }}</p>
                    <p><strong>Nombre de joueurs:</strong> {{ $equipe->joueurs->count() }}</p>
                </div>
            </div>
        </div>
    </div>

    @if($equipe->joueurs->count() > 0)
        <div class="card">
            <div class="card-header">
                <h3>Joueurs de l'équipe</h3>
            </div>
            <div class="card-body">
                <div class="row">
                    @foreach($equipe->joueurs as $joueur)
                        <div class="col-md-3 mb-4">
                            <div class="card h-100">
                                <img src="{{ $joueur->photo_url }}" class="card-img-top" alt="{{ $joueur->prenom }} {{ $joueur->nom }}" style="height: 200px; object-fit: cover;">
                                <div class="card-body">
                                    <h5 class="card-title">{{ $joueur->prenom }} {{ $joueur->nom }}</h5>
                                    <p class="card-text">
                                        <strong>Numéro:</strong> {{ $joueur->numero }}<br>
                                        <strong>Poste:</strong> {{ $joueur->poste }}
                                    </p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    @endif

    <div class="mt-3">
        <a href="{{ route('equipes.index') }}" class="btn btn-secondary">Retour à la liste</a>
    </div>
@endsection