@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

<h1>Modifier un plateforme</h1>
@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

@foreach($plateformes as $plateforme)

    <form action="{{ route('plateformes.update', $plateforme->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <label>Nom de la plateforme</label>
        <textarea name="nom">{{ old('nom', $plateforme->nom) }}</textarea>

        <button type="submit">Modifier</button>
    </form>
@endforeach