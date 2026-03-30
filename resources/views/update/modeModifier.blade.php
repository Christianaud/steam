@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')


<h1>Modifier un mode</h1>
@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
@foreach($modes as $mode)

    <form action="{{ route('modes.update', $mode->id) }}" method="POST">
        @csrf
        @method('PATCH')

        <label>Nom du mode</label>
        <textarea name="nom">{{ old('nom', $mode->nom) }}</textarea>

        <button type="submit">Modifier</button>
    </form>
@endforeach