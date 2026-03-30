@extends('layout.delete')

@section('title', 'Supprimer un type')

@section('contenu')

<table class="table table-bordered">
    <thead>
        <tr>
            
            <th>Nom du type</th>
            <th>Action</th>
        </tr>
    </thead>

    <tbody>
        @foreach($types as $type)
            <tr>
                <td>{{ $type->nom }}</td>
                <td>
                    <form method="POST"
                        action="{{ route('types.destroy', $type->id) }}">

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