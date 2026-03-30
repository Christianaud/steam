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

<form action="{{ route('commentaires.update', $commentaire->id) }}" method="POST">
    @csrf
    @method('PATCH')

    <label>Contenu</label>
    <textarea name="contenu">{{ old('contenu', $commentaire->contenu) }}</textarea>

    <label>Satisfaction (1 à 5)</label>
    <input type="number" name="satisfactionEtoile" min="1" max="5" value="{{ old('satisfactionEtoile', $commentaire->satisfactionEtoile) }}">

    <label >usager</label>
    <input name="usager_id" value="{{ $commentaire->usager_id }}" hidden>

    <label >Le jeu concerné</label>1
    <input name="jeu_id" value="{{ $commentaire->jeu_id }}" hidden>

    <button type="submit">Modifier</button>
</form>
@endsection
