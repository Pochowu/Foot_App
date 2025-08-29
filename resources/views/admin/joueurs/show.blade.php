@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails du joueur: {{ $joueur->prenom }} {{ $joueur->nom }}</h1>
        <div>
            <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-secondary">← Retour aux joueurs</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                <img src="{{ $joueur->photo_url }}" class="card-img-top" alt="{{ $joueur->prenom }} {{ $joueur->nom }}" style="height: 300px; object-fit: cover;">
                <div class="card-body text-center">
                    <h4 class="card-title">{{ $joueur->prenom }} {{ $joueur->nom }}</h4>
                    <p class="card-text">
                        <strong>Numéro:</strong> #{{ $joueur->numero }}<br>
                        <strong>Poste:</strong> {{ $joueur->poste }}<br>
                        <strong>Équipe:</strong> {{ $equipe->nom }}
                    </p>
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2 justify-content-center">
                        <a href="{{ route('admin.joueurs.edit', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" class="btn btn-warning btn-sm">
                            Modifier
                        </a>
                        <form action="{{ route('admin.joueurs.destroy', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">
                                Supprimer
                            </button>
                        </form>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Informations de l'équipe</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <p><strong>Équipe:</strong> {{ $equipe->nom }}</p>
                            <p><strong>Coach:</strong> {{ $equipe->coach }}</p>
                            <p><strong>Ville:</strong> {{ $equipe->ville }}</p>
                        </div>
                        <div class="col-md-6">
                            @if($equipe->logo)
                                <img src="{{ asset('storage/' . $equipe->logo) }}" alt="{{ $equipe->nom }}" class="img-fluid rounded" style="max-height: 100px;">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <div class="card mt-3">
                <div class="card-header">
                    <h5 class="mb-0">Actions rapides</h5>
                </div>
                <div class="card-body">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.equipes.show', $equipe->id) }}" class="btn btn-info">
                            Voir l'équipe complète
                        </a>
                        <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="btn btn-success">
                            + Ajouter un autre joueur
                        </a>
                        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-primary">
                            Voir tous les joueurs
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection