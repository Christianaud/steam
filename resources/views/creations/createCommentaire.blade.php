@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

<h1>Ajouter un commentaire pour : {{ $jeu->titre }}</h1>
<p>Utilisateur : {{ $usager->email }}</p>

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<form action="{{ route('commentaires.store') }}" method="POST">
    @csrf
    <input type="hidden" name="jeu_id" value="{{ $jeu->id }}">
    <input type="hidden" name="usager_id" value="{{ $usager->id }}">

    <label>Contenu</label>
    <textarea name="contenu">{{ old('contenu') }}</textarea>

    <label>Note (1 à 5)</label>
    <input type="number" name="satisfactionEtoile" min="1" max="5" value="{{ old('satisfactionEtoile') }}">

    <button type="submit">Ajouter</button>
</form>
@endsection