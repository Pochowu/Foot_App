@extends('layouts.app')

@section('content')
    <h1 class="mb-4">Modifier le joueur {{ $joueur->prenom }} {{ $joueur->nom }}</h1>
    <div class="mb-3">
        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-secondary">
            ← Retour à la liste des joueurs
        </a>
    </div>
    
    <form action="{{ route('admin.joueurs.update', ['equipeId' => $equipe->id, 'joueurId' => $joueur->id]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="prenom" class="form-label">Prénom</label>
                    <input type="text" class="form-control" id="prenom" name="prenom" value="{{ old('prenom', $joueur->prenom) }}" required>
                </div>

                <div class="mb-3">
                    <label for="nom" class="form-label">Nom</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $joueur->nom) }}" required>
                </div>

                <div class="mb-3">
                    <label for="numero" class="form-label">Numéro</label>
                    <input type="number" class="form-control" id="numero" name="numero" value="{{ old('numero', $joueur->numero) }}" min="1" max="99" required>
                </div>

                <div class="mb-3">
                    <label for="poste" class="form-label">Poste</label>
                    <select class="form-select" id="poste" name="poste" required>
                        <option value="Gardien" {{ $joueur->poste == 'Gardien' ? 'selected' : '' }}>Gardien</option>
                        <option value="Défenseur" {{ $joueur->poste == 'Défenseur' ? 'selected' : '' }}>Défenseur</option>
                        <option value="Milieu" {{ $joueur->poste == 'Milieu' ? 'selected' : '' }}>Milieu</option>
                        <option value="Attaquant" {{ $joueur->poste == 'Attaquant' ? 'selected' : '' }}>Attaquant</option>
                    </select>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="photo" class="form-label">Photo</label>
                    <input type="file" class="form-control" id="photo" name="photo" accept="image/*">
                    <div class="form-text">Laissez vide pour conserver l'actuelle</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Photo actuelle</label>
                    <div class="border p-3 text-center" style="height: 200px;">
                        <img src="{{ $joueur->photo_url }}" class="img-fluid" style="max-height: 180px;">
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Modifier le joueur</button>
        <a href="{{ route('admin.joueurs.index', $equipe->id) }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection