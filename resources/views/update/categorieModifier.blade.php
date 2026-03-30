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
<h1>Modifier un catégorie</h1>

@foreach($categories as $categorie)

    <form action="{{ route('categories.update', $categorie->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <label>Nom de la catégorie</label>
        <textarea name="nom">{{ old('nom', $categorie->nom) }}</textarea>

        <button type="submit">Modifier</button>
    </form>
@endforeach