@extends('layout.form')

@section('contenu')
<div class="container mt-4">
    <h1 class="mb-4">Modifier l'étudiant</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    
    <form action="{{ route('etudiants.update', $etudiant->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <div class="mb-3">
            <label for="nom" class="form-label">Nom</label>
            <input type="text" class="form-control" name="nom" id="nom" value="{{ old('nom', $etudiant->nom) }}">
            @error('nom')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="prenom" class="form-label">Prénom</label>
            <input type="text" class="form-control" name="prenom" id="prenom" value="{{ old('prenom', $etudiant->prenom) }}">
            @error('prenom')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <div class="mb-3">
            <label for="groupe_id" class="form-label">Groupe</label>
            <select class="form-control" name="groupe_id" id="groupe_id">
                @foreach($groupes as $groupe)
                    <option value="{{ $groupe->id }}" {{ $etudiant->groupe_id == $groupe->id ? 'selected' : '' }}>
                        {{ $groupe->nom }} {{ $groupe->session }} {{ $groupe->code }}
                    </option>
                @endforeach
            </select>
            @error('groupe_id')
                <div class="text-danger">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>
    </form>
</div>
@endsection
