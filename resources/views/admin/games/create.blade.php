@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Créer un Match</h1>
        <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ route('admin.games.store') }}" method="POST">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Informations du match</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="competition_id" class="form-label">Compétition *</label>
                            <select class="form-select" id="competition_id" name="competition_id" required>
                                <option value="">Sélectionner une compétition</option>
                                @foreach($competitions as $competition)
                                    <option value="{{ $competition->id }}" {{ request('competition') == $competition->id ? 'selected' : '' }}>
                                        {{ $competition->nom }} ({{ $competition->saison }}/{{ $competition->saison + 1 }})
                                    </option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="date_match" class="form-label">Date du match *</label>
                            <input type="date" class="form-control" id="date_match" name="date_match" required>
                        </div>

                        <div class="mb-3">
                            <label for="heure" class="form-label">Heure *</label>
                            <input type="time" class="form-control" id="heure" name="heure" required>
                        </div>

                        <div class="mb-3">
                            <label for="statut" class="form-label">Statut *</label>
                            <select class="form-select" id="statut" name="statut" required>
                                <option value="planifié">Planifié</option>
                                <option value="en_cours">En cours</option>
                                <option value="terminé">Terminé</option>
                                <option value="annulé">Annulé</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-6">
                <div class="card mb-4">
                    <div class="card-header">
                        <h5 class="mb-0">Équipes</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="equipe_domicile_id" class="form-label">Équipe à domicile *</label>
                            <select class="form-select" id="equipe_domicile_id" name="equipe_domicile_id" required>
                                <option value="">Sélectionner une équipe</option>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}">{{ $equipe->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="mb-3">
                            <label for="equipe_visiteur_id" class="form-label">Équipe visiteur *</label>
                            <select class="form-select" id="equipe_visiteur_id" name="equipe_visiteur_id" required>
                                <option value="">Sélectionner une équipe</option>
                                @foreach($equipes as $equipe)
                                    <option value="{{ $equipe->id }}">{{ $equipe->nom }}</option>
                                @endforeach
                            </select>
                        </div>

                        <div class="row">
                            <div class="col-md-6">
                                <label for="score_domicile" class="form-label">Score domicile</label>
                                <input type="number" class="form-control" id="score_domicile" name="score_domicile" min="0" value="0">
                            </div>
                            <div class="col-md-6">
                                <label for="score_visiteur" class="form-label">Score visiteur</label>
                                <input type="number" class="form-control" id="score_visiteur" name="score_visiteur" min="0" value="0">
                            </div>
                        </div>
                    </div>
                </div>

                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Lieu</h5>
                    </div>
                    <div class="card-body">
                        <div class="mb-3">
                            <label for="stade" class="form-label">Stade *</label>
                            <input type="text" class="form-control" id="stade" name="stade" required>
                        </div>

                        <div class="mb-3">
                            <label for="ville" class="form-label">Ville *</label>
                            <input type="text" class="form-control" id="ville" name="ville" required>
                        </div>

                        <div class="mb-3">
                            <label for="commentaires" class="form-label">Commentaires</label>
                            <textarea class="form-control" id="commentaires" name="commentaires" rows="3"></textarea>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Créer le match</button>
        <a href="{{ route('admin.games.index') }}" class="btn btn-secondary">Annuler</a>
    </form>

    <script>
        // Empêcher la sélection de la même équipe
        document.getElementById('equipe_domicile_id').addEventListener('change', function() {
            const visiteurSelect = document.getElementById('equipe_visiteur_id');
            const options = visiteurSelect.options;
            
            for (let i = 0; i < options.length; i++) {
                options[i].style.display = 'block';
            }
            
            if (this.value) {
                const selectedOption = visiteurSelect.querySelector(`option[value="${this.value}"]`);
                if (selectedOption) {
                    selectedOption.style.display = 'none';
                }
            }
        });

        document.getElementById('equipe_visiteur_id').addEventListener('change', function() {
            const domicileSelect = document.getElementById('equipe_domicile_id');
            const options = domicileSelect.options;
            
            for (let i = 0; i < options.length; i++) {
                options[i].style.display = 'block';
            }
            
            if (this.value) {
                const selectedOption = domicileSelect.querySelector(`option[value="${this.value}"]`);
                if (selectedOption) {
                    selectedOption.style.display = 'none';
                }
            }
        });
    </script>
@endsection