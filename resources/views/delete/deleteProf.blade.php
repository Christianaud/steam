@extends('layout.delete')

@section('title', 'Supprimer un prof')

@section('contenu')
<table class="table table-bordered">
    <thead>
        <tr>
            
            <th>Nom du prof</th>
            <th>Prenom du prof</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($profs as $prof)
            <tr>
                <td>{{ $prof->nom }}</td>
                <td>{{ $prof->prenom }}</td>
                <td>
                    <form method="POST"
                        action="{{ route('profs.destroy', $prof->id) }}">

                        @csrf
                        @method('DELETE')

                        <button type="submit" class="btn btn-danger btn-sm">
                            Supprimer
                        </button>
                    </form>
                </td>
            </tr>
        @endforeach
    </tbody>
</table>
@endsection