@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Créer une Compétition</h1>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ route('admin.competitions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la compétition *</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type de compétition *</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="">Sélectionner un type</option>
                        <option value="league">Ligue</option>
                        <option value="cup">Coupe</option>
                        <option value="tournament">Tournoi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="pays" class="form-label">Pays</label>
                    <input type="text" class="form-control" id="pays" name="pays" placeholder="Ex: France, International...">
                </div>

                <div class="mb-3">
                    <label for="saison" class="form-label">Saison *</label>
                    <input type="number" class="form-control" id="saison" name="saison" 
                           min="2000" max="2100" value="{{ date('Y') }}" required>
                    <div class="form-text">Ex: 2024 pour la saison 2024/2025</div>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="active" name="active" value="1" checked>
                    <label class="form-check-label" for="active">Compétition active</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <div class="form-text">Format: JPEG, PNG, JPG, GIF (max 2MB)</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Aperçu du logo</label>
                    <div id="logoPreview" class="border p-3 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                        <span class="text-muted">Aperçu du logo</span>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Créer la compétition</button>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">Annuler</a>
    </form>

    <script>
        // Aperçu du logo avant upload
        document.getElementById('logo').addEventListener('change', function(e) {
            const preview = document.getElementById('logoPreview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-fluid" style="max-height: 180px;">`;
                }
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '<span class="text-muted">Aperçu du logo</span>';
            }
        });
    </script>
@endsection