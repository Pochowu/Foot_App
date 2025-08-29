@extends('layouts.app')

@section('content')
<div class="container">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Ajouter un but</h1>
        <a href="{{ route('admin.buts.index', $game->id) }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ route('admin.buts.store', $game->id) }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">Informations du but</div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label class="form-label">Équipe *</label>
                            <select class="form-select" id="equipe_id" name="equipe_id" required>
                                <option value="">Sélectionner une équipe</option>
                                <option value="{{ $game->equipe_domicile_id }}">{{ $game->equipeDomicile->nom }}</option>
                                <option value="{{ $game->equipe_visiteur_id }}">{{ $game->equipeVisiteur->nom }}</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Joueur *</label>
                            <select class="form-select" id="joueur_id" name="joueur_id" required disabled>
                                <option value="">Sélectionner d'abord une équipe</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Minute *</label>
                            <input type="number" class="form-control" name="minute" min="1" max="120" required>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Type de but *</label>
                            <select class="form-select" name="type" required>
                                <option value="normal">Normal</option>
                                <option value="penalty">Pénalty</option>
                                <option value="csc">But contre son camp</option>
                            </select>
                        </div>

                        <div class="mb-3">
                            <label class="form-label">Description</label>
                            <textarea class="form-control" name="description" rows="3"></textarea>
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
                        <p><strong>Heure:</strong> {{ $game->heure }}</p>
                        <p><strong>Compétition:</strong> {{ $game->competition->nom }}</p>
                        <p><strong>Stade:</strong> {{ $game->stade }}, {{ $game->ville }}</p>
                        <p><strong>Score actuel:</strong> {{ $game->score_domicile }} - {{ $game->score_visiteur }}</p>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter le but</button>
        <a href="{{ route('admin.buts.index', $game->id) }}" class="btn btn-secondary">Annuler</a>
    </form>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const equipeSelect = document.getElementById('equipe_id');
    const joueurSelect = document.getElementById('joueur_id');

    equipeSelect.addEventListener('change', function() {
        const equipeId = this.value;
        
        if (equipeId) {
            // Activer le select des joueurs
            joueurSelect.disabled = false;
            
            // Charger les joueurs de l'équipe sélectionnée
            fetch(`/admin/api/equipes/${equipeId}/joueurs`)
                .then(response => {
                    if (!response.ok) {
                        throw new Error('Erreur réseau');
                    }
                    return response.json();
                })
                .then(joueurs => {
                    joueurSelect.innerHTML = '<option value="">Sélectionner un joueur</option>';
                    
                    joueurs.forEach(joueur => {
                        const option = document.createElement('option');
                        option.value = joueur.id;
                        option.textContent = `${joueur.prenom} ${joueur.nom} (#${joueur.numero})`;
                        joueurSelect.appendChild(option);
                    });
                })
                .catch(error => {
                    console.error('Erreur:', error);
                    joueurSelect.innerHTML = '<option value="">Erreur de chargement</option>';
                });
        } else {
            // Désactiver et vider le select des joueurs
            joueurSelect.disabled = true;
            joueurSelect.innerHTML = '<option value="">Sélectionner d\'abord une équipe</option>';
        }
    });

    // Pré-sélectionner l'équipe si on revient sur la page
    @if(old('equipe_id'))
        equipeSelect.value = "{{ old('equipe_id') }}";
        equipeSelect.dispatchEvent(new Event('change'));
        
        @if(old('joueur_id'))
            setTimeout(() => {
                joueurSelect.value = "{{ old('joueur_id') }}";
            }, 500);
        @endif
    @endif
});
</script>
@endsection