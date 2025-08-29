@extends('layouts.app')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1>Modifier la compétition: {{ $competition->nom }}</h1>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">← Retour</a>
    </div>

    <form action="{{ route('admin.competitions.update', $competition->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label for="nom" class="form-label">Nom de la compétition *</label>
                    <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $competition->nom) }}" required>
                </div>

                <div class="mb-3">
                    <label for="type" class="form-label">Type de compétition *</label>
                    <select class="form-select" id="type" name="type" required>
                        <option value="league" {{ $competition->type == 'league' ? 'selected' : '' }}>Ligue</option>
                        <option value="cup" {{ $competition->type == 'cup' ? 'selected' : '' }}>Coupe</option>
                        <option value="tournament" {{ $competition->type == 'tournament' ? 'selected' : '' }}>Tournoi</option>
                    </select>
                </div>

                <div class="mb-3">
                    <label for="pays" class="form-label">Pays</label>
                    <input type="text" class="form-control" id="pays" name="pays" value="{{ old('pays', $competition->pays) }}" placeholder="Ex: France, International...">
                </div>

                <div class="mb-3">
                    <label for="saison" class="form-label">Saison *</label>
                    <input type="number" class="form-control" id="saison" name="saison" 
                           value="{{ old('saison', $competition->saison) }}" min="2000" max="2100" required>
                </div>

                <div class="mb-3 form-check">
                    <input type="checkbox" class="form-check-input" id="active" name="active" value="1" {{ $competition->active ? 'checked' : '' }}>
                    <label class="form-check-label" for="active">Compétition active</label>
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label for="logo" class="form-label">Logo</label>
                    <input type="file" class="form-control" id="logo" name="logo" accept="image/*">
                    <div class="form-text">Laissez vide pour conserver l'actuel</div>
                </div>

                <div class="mb-3">
                    <label class="form-label">Logo actuel</label>
                    <div class="border p-3 text-center" style="height: 200px;">
                        @if($competition->logo)
                            <img src="{{ $competition->logo_url }}" class="img-fluid" style="max-height: 180px;">
                        @else
                            <span class="text-muted">Aucun logo</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Modifier la compétition</button>
        <a href="{{ route('admin.competitions.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection