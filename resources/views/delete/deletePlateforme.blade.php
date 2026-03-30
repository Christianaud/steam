@extends('layout.delete')

@section('title', 'Supprimer une plateforme')

@section('contenu')

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nom du plateforme</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($plateformes as $plateforme)
            <tr>
                <td>{{ $plateforme->nom }}</td>
                <td>
                    <form method="POST" action="{{ route('plateformes.destroy', ['id' => $plateforme->id]) }}">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="btn btn-danger">Supprimer</button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection