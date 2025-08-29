@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Gestion des Équipes</h1>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-info">Dashboard</a>
            <a href="{{ route('admin.competitions.index') }}" class="btn btn-warning">Compétitions</a>
            <a href="{{ route('admin.games.index') }}" class="btn btn-primary">Matches</a>
            <a href="{{ route('admin.equipes.create') }}" class="btn btn-success">Nouvelle Équipe</a>
        </div>
    </div>

    <table class="table table-striped">
        <thead>
            <tr>
                <th>Logo</th>
                <th>Nom</th>
                <th>Coach</th>
                <th>Ville</th>
                <th>Joueurs</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($equipes as $equipe)
                <tr>
                    <td>
                        @if($equipe->logo)
                            <img src="{{ asset('storage/' . $equipe->logo) }}" alt="{{ $equipe->nom }}" width="50" height="50" style="object-fit: cover;">
                        @endif
                    </td>
                    <td>{{ $equipe->nom }}</td>
                    <td>{{ $equipe->coach }}</td>
                    <td>{{ $equipe->ville }}</td>
                    <td>{{ $equipe->joueurs_count }} joueur(s)</td>
                    <td>
                        <div class="d-flex flex-column gap-2">
                            <!-- Nouveau lien pour voir les détails -->
                            <a href="{{ route('admin.equipes.show', $equipe->id) }}" class="btn btn-info btn-sm">
                                Voir détails
                            </a>
                            
                            <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-primary btn-sm">
                                Gérer Joueurs
                            </a>
                            
                            <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="btn btn-success btn-sm">
                                + Ajouter Joueur
                            </a>
                            
                            <a href="{{ route('admin.equipes.edit', $equipe->id) }}" class="btn btn-warning btn-sm">Modifier</a>
                            
                            <form action="{{ route('admin.equipes.destroy', $equipe->id) }}" method="POST" class="d-inline">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Êtes-vous sûr ?')">Supprimer</button>
                            </form>
                        </div>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
@endsection