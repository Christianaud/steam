@extends('layout.delete')

@section('title', 'Supprimer un mode')

@section('contenu')
<table class="table table-bordered">
    <thead>
        <tr>
            <th>Nom du genre</th>
            <th>Action</th>
        </tr>
    </thead>
    <tbody>
        @foreach($modes as $mode)
            <tr>
                <td>{{ $mode->nom }}</td>
                <td>
                    <form method="POST" action="{{ route('modes.destroy', ['id' => $mode->id]) }}">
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