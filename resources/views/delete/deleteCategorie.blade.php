@extends('layout.delete')

@section('title', 'suppression de catégorie')

@section('contenu')
<div class="container">
<table class="table">
    <thead>
        <tr>
            <th>Nom du categorie</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($categories as $categorie)
            <tr>
                <td>{{ $categorie->nom }}</td>
                <td>
                    <form method="POST" action="{{ route('categories.destroy', ['id' => $categorie->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
</div>
@endsection