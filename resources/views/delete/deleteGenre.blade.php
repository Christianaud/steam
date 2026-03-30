@extends('layout.delete')

@section('title', 'supprmier un genre')

@section('contenu')

<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nom du genre</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($genres as $genre)
            <tr>
                <td>{{ $genre->nom }}</td>
                <td>
                    <form method="POST" action="{{ route('genres.destroy', ['id' => $genre->id]) }}">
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

