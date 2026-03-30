@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

<section>
    
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form method="post" action="{{ route('types.store') }}">
        @csrf
        <div class="form-group">
            <label for="nom">Nom du nouveau type</label>
            <input type="text" class="form-control" id="nom" placeholder="Jeux de sport" name="nom" >
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</section>