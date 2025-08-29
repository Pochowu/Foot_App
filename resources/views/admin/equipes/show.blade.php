@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Détails de l'équipe: {{ $equipe->nom }}</h1>
        <div>
            <a href="{{ route('admin.equipes.index') }}" class="btn btn-secondary">← Retour aux équipes</a>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4">
            <div class="card">
                @if($equipe->logo)
                    <img src="{{ asset('storage/' . $equipe->logo) }}" class="card-img-top" alt="{{ $equipe->nom }}">
                @endif
                <div class="card-body">
                    <h5 class="card-title">{{ $equipe->nom }}</h5>
                    <p class="card-text">
                        <strong>Coach:</strong> {{ $equipe->coach }}<br>
                        <strong>Ville:</strong> {{ $equipe->ville }}<br>
                        <strong>Nombre de joueurs:</strong> {{ $equipe->joueurs->count() }}
                    </p>
                </div>
                <div class="card-footer">
                    <div class="d-flex gap-2">
                        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-info btn-sm">
                            Voir les joueurs
                        </a>
                        <a href="{{ route('admin.equipes.edit', $equipe->id) }}" class="btn btn-warning btn-sm">
                            Modifier
                        </a>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-md-8">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">Joueurs de l'équipe</h5>
                </div>
                <div class="card-body">
                    @if($equipe->joueurs->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Photo</th>
                                        <th>Nom</th>
                                        <th>Numéro</th>
                                        <th>Poste</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($equipe->joueurs as $joueur)
                                        <tr>
                                            <td>
                                                <img src="{{ $joueur->photo_url }}" alt="{{ $joueur->prenom }} {{ $joueur->nom }}" width="40" height="40" style="object-fit: cover;" class="rounded">
                                            </td>
                                            <td>{{ $joueur->prenom }} {{ $joueur->nom }}</td>
                                            <td>#{{ $joueur->numero }}</td>
                                            <td>{{ $joueur->poste }}</td>
                                            <td>
                                                <div class="d-flex gap-1">
                                                    <a href="{{ route('admin.joueurs.show', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" class="btn btn-info btn-sm">
                                                        Voir
                                                    </a>
                                                    <a href="{{ route('admin.joueurs.edit', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" class="btn btn-warning btn-sm">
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
                        <div class="alert alert-info">
                            Aucun joueur dans cette équipe.
                            <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="alert-link">
                                Ajouter le premier joueur
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
@endsection