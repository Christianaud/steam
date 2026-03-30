@extends('layout.delete')

@section('title', 'Supprimer un groupe')

@section('contenu')
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Code</th>
            <th>Nom</th>
            <th>Session</th>
            <th>Professeur</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($groupes as $groupe)
            <tr>
                <td>{{ $groupe->code }}</td>
                <td>{{ $groupe->nom }}</td>
                <td>{{ $groupe->session }}</td>
                <td>{{ $groupe->prof->nom ?? 'Non attribué' }}</td>

                <td>
                    <form method="POST"
                        action="{{ route('groupes.destroy', $groupe->id) }}">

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