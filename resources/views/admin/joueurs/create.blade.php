@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Ajouter un joueur à {{ $equipe->nom }}</h1>
    <div class="mb-3">
        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-secondary">
            ← Retour à la liste des joueurs
        </a>
    </div>

    <form action="{{ route('admin.joueurs.store', $equipe->id) }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" required>
                </div>

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" required>
                </div>

                <div class="mb-3">
                    <label for="numero" class="form-label">Numéro</label>
                    <input type="number" class="form-control" id="numero" name="numero" min="1" max="99" required>
                </div>

                <div class="mb-3">
                    <label for="poste" class="form-label">Poste</label>
                    <select class="form-select" id="poste" name="poste" required>
                        <option value="">Sélectionner un poste</option>
                        <option value="Gardien">Gardien</option>
                        <option value="Défenseur">Défenseur</option>
                        <option value="Milieu">Milieu</option>
                        <option value="Attaquant">Attaquant</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="photo" class="form-label">Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    <div class="form-text">Format: JPEG, PNG, JPG, GIF (max 2MB)</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Aperçu de la photo</label>
                    <div id="photoPreview" class="border p-3 text-center" style="height: 200px; display: flex; align-items: center; justify-content: center;">
                        <span class="text-muted">Aperçu de la photo</span>
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Ajouter le joueur</button>
        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-secondary">Annuler</a>
    </form>

    <script>
        // Aperçu de la photo avant upload
        document.getElementById('photo').addEventListener('change', function(e) {
            const preview = document.getElementById('photoPreview');
            const file = e.target.files[0];
            
            if (file) {
                const reader = new FileReader();
                reader.onload = function(e) {
                    preview.innerHTML = `<img src="${e.target.result}" class="img-fluid" style="max-height: 180px;">`;
                }
                reader.readAsDataURL(file);
            } else {
                preview.innerHTML = '<span class="text-muted">Aperçu de la photo</span>';
            }
        });
    </script>
@endsection