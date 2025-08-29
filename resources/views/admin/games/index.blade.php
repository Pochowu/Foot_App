@extends('layouts.app')

@section('title', 'Gestion des Matches - Administration')

@section('content')
<div class="container-fluid py-4">
    <!-- Header -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h2 text-gradient">⚽ Gestion des Matches</h1>
            <p class="text-muted">Administration complète des matches et résultats</p>
        </div>
        <div>
            <a href="{{ route('admin.dashboard') }}" class="btn btn-info">
                <i class="fas fa-tachometer-alt"></i> Dashboard
            </a>
            <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                <i class="fas fa-plus"></i> Nouveau Match
            </a>
        </div>
    </div>

    <!-- Cartes de statistiques -->
    <div class="row mb-4">
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle bg-primary text-white mb-3">
                        <i class="fas fa-calendar-alt fa-2x"></i>
                    </div>
                    <h5 class="card-title">Total Matches</h5>
                    <!-- CORRECTION : Utiliser total() pour la pagination -->
                    <h2 class="text-primary">{{ $games->total() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle bg-success text-white mb-3">
                        <i class="fas fa-check-circle fa-2x"></i>
                    </div>
                    <h5 class="card-title">Terminés</h5>
                    <!-- CORRECTION : Compter sur la collection de la page actuelle -->
                    <h2 class="text-success">{{ $games->where('statut', 'terminé')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle bg-warning text-white mb-3">
                        <i class="fas fa-clock fa-2x"></i>
                    </div>
                    <h5 class="card-title">Planifiés</h5>
                    <h2 class="text-warning">{{ $games->where('statut', 'planifié')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <div class="icon-circle bg-info text-white mb-3">
                        <i class="fas fa-running fa-2x"></i>
                    </div>
                    <h5 class="card-title">En Cours</h5>
                    <h2 class="text-info">{{ $games->where('statut', 'en_cours')->count() }}</h2>
                </div>
            </div>
        </div>
    </div>

    <!-- Carte principale -->
    <div class="card border-0 shadow-lg">
        <div class="card-header bg-white py-3">
            <div class="d-flex justify-content-between align-items-center">
                <h5 class="mb-0">Liste des Matches (Page {{ $games->currentPage() }}/{{ $games->lastPage() }})</h5>
                <div class="btn-group">
                    <a href="{{ route('admin.competitions.index') }}" class="btn btn-outline-primary">
                        <i class="fas fa-trophy"></i> Compétitions
                    </a>
                    <a href="{{ route('admin.equipes.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-users"></i> Équipes
                    </a>
                </div>
            </div>
        </div>
        <div class="card-body">
            @if($games->count() > 0)
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Date/Heure</th>
                                <th>Compétition</th>
                                <th>Équipes</th>
                                <th>Score</th>
                                <th>Stade</th>
                                <th>Statut</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($games as $game)
                                <tr class="animate-fade-in">
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span class="fw-bold">{{ $game->date_match->format('d/m/Y') }}</span>
                                            <small class="text-muted">{{ $game->heure }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge bg-info text-dark">
                                            {{ $game->competition->nom }}
                                        </span>
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <div class="d-flex align-items-center mb-1">
                                                @if($game->equipeDomicile->logo)
                                                    <img src="{{ asset('storage/' . $game->equipeDomicile->logo) }}" 
                                                         alt="{{ $game->equipeDomicile->nom }}" 
                                                         class="rounded me-2" 
                                                         style="width: 30px; height: 30px; object-fit: cover;">
                                                @endif
                                                <span class="fw-bold">{{ $game->equipeDomicile->nom }}</span>
                                            </div>
                                            <div class="d-flex align-items-center">
                                                @if($game->equipeVisiteur->logo)
                                                    <img src="{{ asset('storage/' . $game->equipeVisiteur->logo) }}" 
                                                         alt="{{ $game->equipeVisiteur->nom }}" 
                                                         class="rounded me-2" 
                                                         style="width: 30px; height: 30px; object-fit: cover;">
                                                @endif
                                                <span class="fw-bold">{{ $game->equipeVisiteur->nom }}</span>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        @if($game->statut === 'terminé')
                                            <span class="display-6 fw-bold text-primary">
                                                {{ $game->score_domicile }} - {{ $game->score_visiteur }}
                                            </span>
                                        @else
                                            <span class="text-muted fst-italic">VS</span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="d-flex flex-column">
                                            <span>{{ $game->stade }}</span>
                                            <small class="text-muted">{{ $game->ville }}</small>
                                        </div>
                                    </td>
                                    <td>
                                        @if($game->statut === 'terminé')
                                            <span class="badge bg-success">
                                                <i class="fas fa-check-circle"></i> Terminé
                                            </span>
                                        @elseif($game->statut === 'en_cours')
                                            <span class="badge bg-warning text-dark">
                                                <i class="fas fa-running"></i> En Cours
                                            </span>
                                        @elseif($game->statut === 'planifié')
                                            <span class="badge bg-info">
                                                <i class="fas fa-clock"></i> Planifié
                                            </span>
                                        @else
                                            <span class="badge bg-secondary">
                                                <i class="fas fa-times-circle"></i> Annulé
                                            </span>
                                        @endif
                                    </td>
                                    <td>
                                        <div class="btn-group-vertical btn-group-sm">
                                            <a href="{{ route('admin.games.show', $game->id) }}" 
                                               class="btn btn-info mb-1" title="Voir détails">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                            <a href="{{ route('admin.buts.index', $game->id) }}" 
                                               class="btn btn-primary mb-1" title="Gérer les buts">
                                                <i class="fas fa-futbol"></i>
                                            </a>
                                            <a href="{{ route('admin.games.edit', $game->id) }}" 
                                               class="btn btn-warning mb-1" title="Modifier">
                                                <i class="fas fa-edit"></i>
                                            </a>
                                            <form action="{{ route('admin.games.destroy', $game->id) }}" method="POST" class="d-inline">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="btn btn-danger" 
                                                        onclick="return confirm('Êtes-vous sûr de vouloir supprimer ce match?')"
                                                        title="Supprimer">
                                                    <i class="fas fa-trash"></i>
                                                </button>
                                            </form>
                                        </div>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <!-- PAGINATION - MAINTENANT ACTIVE -->
                <div class="d-flex justify-content-center mt-4">
                    {{ $games->links() }}
                </div>

            @else
                <div class="text-center py-5">
                    <div class="empty-state">
                        <i class="fas fa-calendar-times fa-4x text-muted mb-3"></i>
                        <h4 class="text-muted">Aucun match programmé</h4>
                        <p class="text-muted">Commencez par créer votre premier match !</p>
                        <a href="{{ route('admin.games.create') }}" class="btn btn-primary btn-lg">
                            <i class="fas fa-plus"></i> Créer un match
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row mt-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm">
                <div class="card-body text-center">
                    <h5 class="card-title mb-3">Actions Rapides</h5>
                    <div class="btn-group" role="group">
                        <a href="{{ route('admin.games.create') }}" class="btn btn-success">
                            <i class="fas fa-plus-circle"></i> Nouveau Match
                        </a>
                        <a href="{{ route('admin.competitions.index') }}" class="btn btn-info">
                            <i class="fas fa-trophy"></i> Voir Compétitions
                        </a>
                        <a href="{{ route('admin.equipes.index') }}" class="btn btn-warning">
                            <i class="fas fa-users"></i> Gérer Équipes
                        </a>
                        <a href="{{ route('admin.dashboard') }}" class="btn btn-secondary">
                            <i class="fas fa-tachometer-alt"></i> Dashboard
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.text-gradient {
    background: linear-gradient(135deg, #2563eb, #10b981);
    -webkit-background-clip: text;
    -webkit-text-fill-color: transparent;
    background-clip: text;
}

.icon-circle {
    width: 60px;
    height: 60px;
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    margin: 0 auto;
}

.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
}

.table th {
    font-weight: 600;
    text-transform: uppercase;
    font-size: 0.875rem;
    color: #6c757d;
    border-top: none;
}

.btn-group-vertical .btn {
    border-radius: 8px;
    margin-bottom: 0.25rem;
}

.empty-state {
    opacity: 0;
    animation: fadeIn 0.6s ease-in-out forwards;
}

@keyframes fadeIn {
    from { opacity: 0; transform: translateY(20px); }
    to { opacity: 1; transform: translateY(0); }
}

.animate-fade-in {
    opacity: 0;
    animation: fadeIn 0.5s ease-in-out forwards;
}

tbody tr:nth-child(1) { animation-delay: 0.1s; }
tbody tr:nth-child(2) { animation-delay: 0.2s; }
tbody tr:nth-child(3) { animation-delay: 0.3s; }
tbody tr:nth-child(n+4) { animation-delay: 0.4s; }

@media (max-width: 768px) {
    .btn-group-vertical {
        flex-direction: row !important;
    }
    
    .btn-group-vertical .btn {
        margin-bottom: 0;
        margin-right: 0.25rem;
    }
    
    .table-responsive {
        font-size: 0.875rem;
    }
}

/* Style pour la pagination */
.pagination {
    justify-content: center;
}

.page-item.active .page-link {
    background: linear-gradient(135deg, #2563eb, #10b981);
    border-color: #2563eb;
}

.page-link {
    color: #2563eb;
    border-radius: 8px;
    margin: 0 2px;
}

.page-link:hover {
    color: #1d4ed8;
    background-color: #f8f9fa;
}
</style>
@endsection

@push('styles')
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/animate.css/4.1.1/animate.min.css">
@endpush