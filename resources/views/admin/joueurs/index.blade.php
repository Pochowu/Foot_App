@extends('layouts.app')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.equipes.index') }}">Équipes</a></li>
                    <li class="breadcrumb-item active">{{ $equipe->nom }}</li>
                </ol>
            </nav>
            <h1 class="h2">👥 Joueurs de {{ $equipe->nom }}</h1>
            <p class="text-muted">Gestion des joueurs de l'équipe</p>
        </div>
        <div class="btn-group">
            <a href="{{ route('admin.equipes.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Équipes
            </a>
            <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nouveau Joueur
            </a>
        </div>
    </div>

    <!-- Statistiques -->
    <div class="row mb-4">
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Total Joueurs</h6>
                    <h3 class="text-primary">{{ $equipe->joueurs->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Attaquants</h6>
                    <h3 class="text-success">{{ $equipe->joueurs->where('poste', 'Attaquant')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Milieux</h6>
                    <h3 class="text-warning">{{ $equipe->joueurs->where('poste', 'Milieu')->count() }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card text-center">
                <div class="card-body">
                    <h6 class="text-muted">Défenseurs</h6>
                    <h3 class="text-info">{{ $equipe->joueurs->where('poste', 'Défenseur')->count() }}</h3>
                </div>
            </div>
        </div>
    </div>

    @if($equipe->joueurs->count() > 0)
        <div class="row">
            @foreach($equipe->joueurs as $joueur)
            <div class="col-xl-3 col-lg-4 col-md-6 mb-4">
                <div class="card h-100 shadow-sm">
                    <!-- Photo du joueur -->
                    <div class="position-relative">
                        <img src="{{ $joueur->photo_url }}" 
                             class="card-img-top" 
                             alt="{{ $joueur->prenom }} {{ $joueur->nom }}"
                             style="height: 250px; object-fit: cover;">
                        <span class="position-absolute top-0 end-0 m-2 badge bg-primary fs-6">
                            #{{ $joueur->numero }}
                        </span>
                    </div>

                    <div class="card-body">
                        <h5 class="card-title">{{ $joueur->prenom }} {{ $joueur->nom }}</h5>
                        
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <span class="badge bg-{{ 
                                $joueur->poste === 'Attaquant' ? 'success' : 
                                ($joueur->poste === 'Milieu' ? 'warning' : 
                                ($joueur->poste === 'Défenseur' ? 'info' : 'secondary')) 
                            }}">
                                {{ $joueur->poste }}
                            </span>
                            <small class="text-muted">Âge: {{ $joueur->age ?? 'N/A' }}</small>
                        </div>

                        <div class="player-stats">
                            <small class="text-muted">
                                <i class="fas fa-birthday-cake"></i> 
                                {{ $joueur->date_naissance ? $joueur->date_naissance->format('d/m/Y') : 'Date non spécifiée' }}
                            </small>
                        </div>
                    </div>

                    <div class="card-footer bg-transparent">
                        <div class="d-grid gap-2 d-md-flex justify-content-md-between">
                            <a href="{{ route('admin.joueurs.show', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" 
                               class="btn btn-info btn-sm flex-fill me-md-1" title="Voir détails">
                                <i class="fas fa-eye"></i>
                            </a>
                            <a href="{{ route('admin.joueurs.edit', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" 
                               class="btn btn-warning btn-sm flex-fill me-md-1" title="Modifier">
                                <i class="fas fa-edit"></i>
                            </a>
                            <form action="{{ route('admin.joueurs.destroy', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" 
                                  method="POST" class="flex-fill">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm w-100" 
                                        onclick="return confirm('Supprimer ce joueur?')" title="Supprimer">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    @else
        <div class="text-center py-5">
            <div class="empty-state">
                <i class="fas fa-users fa-4x text-muted mb-3"></i>
                <h4 class="text-muted">Aucun joueur dans cette équipe</h4>
                <p class="text-muted">Commencez par ajouter le premier joueur !</p>
                <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="btn btn-primary btn-lg">
                    <i class="fas fa-plus"></i> Ajouter le premier joueur
                </a>
            </div>
        </div>
    @endif

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">Actions Rapides</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.joueurs.create', $equipe->id) }}" class="btn btn-success">
                            <i class="fas fa-user-plus"></i> Nouveau Joueur
                        </a>
                        <a href="{{ route('admin.equipes.show', $equipe->id) }}" class="btn btn-info">
                            <i class="fas fa-info-circle"></i> Voir l'Équipe
                        </a>
                        <a href="{{ route('admin.equipes.index') }}" class="btn btn-secondary">
                            <i class="fas fa-list"></i> Toutes les Équipes
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.player-stats {
    border-top: 1px solid #eee;
    padding-top: 0.5rem;
    margin-top: 0.5rem;
}

.empty-state {
    opacity: 0;
    animation: fadeIn 0.6s ease-in-out forwards;
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15);
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.breadcrumb {
    background: transparent;
    padding: 0;
    margin-bottom: 0.5rem;
}

.btn-group .btn {
    border-radius: 8px;
}
</style>
@endsection