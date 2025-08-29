@extends('layouts.app')

@section('content')
    <h1 class="mb-4">{{ isset($equipe) ? 'Modifier' : 'Créer' }} une Équipe</h1>

    <form action="{{ isset($equipe) ? route('admin.equipes.update', $equipe->id) : route('admin.equipes.store') }}" method="POST" enctype="multipart/form-data">
        @csrf
        @if(isset($equipe))
            @method('PUT')
        @endif

        <div class="mb-3">
            <label for="nom" class="form-label">Nom de l'équipe</label>
            <input type="text" class="form-control" id="nom" name="nom" value="{{ old('nom', $equipe->nom ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="logo" class="form-label">Logo</label>
            <input type="file" class="form-control" id="logo" name="logo">
            @if(isset($equipe) && $equipe->logo)
                <div class="mt-2">
                    <img src="{{ asset('storage/' . $equipe->logo) }}" alt="Logo actuel" width="100">
                </div>
            @endif
        </div>

        <div class="mb-3">
            <label for="coach" class="form-label">Coach</label>
            <input type="text" class="form-control" id="coach" name="coach" value="{{ old('coach', $equipe->coach ?? '') }}" required>
        </div>

        <div class="mb-3">
            <label for="ville" class="form-label">Ville</label>
            <input type="text" class="form-control" id="ville" name="ville" value="{{ old('ville', $equipe->ville ?? '') }}" required>
        </div>

        <button type="submit" class="btn btn-primary">{{ isset($equipe) ? 'Modifier' : 'Créer' }}</button>
        <a href="{{ route('admin.equipes.index') }}" class="btn btn-secondary">Annuler</a>
    </form>
@endsection