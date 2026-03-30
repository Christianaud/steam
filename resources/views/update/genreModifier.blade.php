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

<h1>Modifier un genre</h1>

@foreach($genres as $genre)

    <form action="{{ route('genres.update', $genre->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <label>Nom de la genre</label>
        <textarea name="nom">{{ old('nom', $genre->nom) }}</textarea>

        <button type="submit">Modifier</button>
    </form>
@endforeach