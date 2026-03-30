@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<div class="container">

<form action="{{ route('etudiants.store') }}" method="POST">
    @csrf
    
    {{-- Sélection du groupe --}}
    <div class="mb-3">
        <label for="groupe_id" class="form-label">Groupe</label>
        <select name="groupe_id" id="groupe_id" class="form-select" required>
            <option value="">-- Choisir un groupe --</option>
            @foreach($groupes as $groupe)
                <option value="{{ $groupe->id }}" {{ old('groupe_id') == $groupe->id ? 'selected' : '' }}>
                    {{ $groupe->nom }} ({{ $groupe->code }}) {{ $groupe->session }} Prof : {{ $groupe->prof?->nom }}
                </option>
            @endforeach
        </select>
    </div>

    {{-- Informations de l'étudiant --}}
    <div class="mb-3">
        <label for="nom" class="form-label">Nom</label>
        <input type="text" name="nom" id="nom" class="form-control" value="{{ old('nom') }}" required>
    </div>

    <div class="mb-3">
        <label for="prenom" class="form-label">Prénom</label>
        <input type="text" name="prenom" id="prenom" class="form-control" value="{{ old('prenom') }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Créer l'étudiant</button>
</form>
</div>

@endsection