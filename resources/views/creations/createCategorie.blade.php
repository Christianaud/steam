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

    <form method="post" action="{{ route('categories.store') }}">
        @csrf
        <div class="form-group">
            <label for="nom">Nom de la nouvelle catégorie</label>
            <input type="text" class="form-control" id="nom" placeholder="AAA" name="nom" >
        </div>
        <button type="submit" class="btn btn-primary">Enregistrer</button>
    </form>
</section>

<style>
    label {
        color:white;
        font: size 25px;
    }
input, .form-control, button {
    position: relative;
    z-index: 10000;
}

</style>
@endsection