@extends('layout.form')

@section('contenu')
<h1>Modifier un type</h1>

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif

<form method="POST" action="{{ route('types.update', $type) }}">
    @csrf
    @method('PATCH')

    <label>Nom du type :</label>
    <input type="text" name="nom" value="{{ $type->nom }}">

    <button type="submit">Modifier</button>
</form>

@endsection
