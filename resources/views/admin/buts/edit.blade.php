@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>{{ isset($but) ? 'Modifier' : 'Ajouter' }} un but</h1>
        <a href="{{ route('admin.buts.index', $game->id) }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ isset($but) ? route('admin.buts.update', ['gameId' => $game->id, 'butId' => $but->id]) : route('admin.buts.store', $game->id) }}" method="POST">
        @csrf
        @if(isset($but)) @method('PUT') @endif

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Informations du but</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Équipe *</label>
                            <select class="form-select" id="equipe_id" name="equipe_id" required>
                                <option value="">Sélectionner une équipe</option>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}" {{ (isset($but) && $but->equipe_id == $equipe->id) ? 'selected' : '' }}>
                                        {{ $equipe->nom }}
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Joueur *</label>
                            <select class="form-select" id="joueur_id" name="joueur_id" required>
                                <option value="">Sélectionner d'abord une équipe</option>
                                @if(isset($but))
                                    <option value="{{ $but->joueur_id }}" selected>
                                        {{ $but->joueur->prenom }} {{ $but->joueur->nom }}
                                    </option>
                                @endif
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Minute *</label>
                            <input type="number" class="form-control" name="minute" 
                                   value="{{ old('minute', $but->minute ?? '') }}" min="1" max="120" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type de but *</label>
                            <select class="form-select" name="type" required>
                                <option value="normal" {{ (isset($but) && $but->type == 'normal') ? 'selected' : '' }}>Normal</option>
                                <option value="penalty" {{ (isset($but) && $but->type == 'penalty') ? 'selected' : '' }}>Pénalty</option>
                                <option value="csc" {{ (isset($but) && $but->type == 'csc') ? 'selected' : '' }}>But contre son camp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3">{{ old('description', $but->description ?? '') }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card">
                    <div class="card-header">Informations du match</div>
                    <div class="card-body">
                        <p><strong>Match:</strong> {{ $game->equipeDomicile->nom }} vs {{ $game->equipeVisiteur->nom }}</p>
                        <p><strong>Date:</strong> {{ $game->date_match->format('d/m/Y') }}</p>
                        <p><strong>Compétition:</strong> {{ $game->competition->nom }}</p>
                        <p><strong>Score actuel:</strong> {{ $game->score_domicile }} - {{ $game->score_visiteur }}</p>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">
            {{ isset($but) ? 'Modifier' : 'Ajouter' }} le but
        </button>
    </form>
</div>

<script>
document.getElementById('equipe_id').addEventListener('change', function() {
    const equipeId = this.value;
    const joueurSelect = document.getElementById('joueur_id');
    
    if (equipeId) {
        fetch(`/admin/api/equipes/${equipeId}/joueurs`)
            .then(response => response.json())
            .then(joueurs => {
                joueurSelect.innerHTML = '<option value="">Sélectionner un joueur</option>';
                joueurs.forEach(joueur => {
                    joueurSelect.innerHTML += `<option value="${joueur.id}">${joueur.prenom} ${joueur.nom} (#${joueur.numero})</option>`;
                });
            });
    } else {
        joueurSelect.innerHTML = '<option value="">Sélectionner d\'abord une équipe</option>';
    }
});
</script>
@endsection