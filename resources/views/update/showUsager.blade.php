@extends('layout.form')

@section('contenu')
<div class="container mt-4">

    <h1 class="mb-4">Liste des usagers</h1>

    <a href="{{ route('usagers.create') }}" class="btn btn-success mb-3">Ajouter un usager</a>

    <table class="table table-bordered table-striped">
        <thead class="table-dark">
            <tr>
                <th>ID</th>
                <th>Login</th>
                <th>Email</th>
                <th>Rôle</th>
                <th>Avatar</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @foreach($usagers as $u)
            <tr>
                <td>{{ $u->id }}</td>
                <td>{{ $u->login }}</td>
                <td>{{ $u->email }}</td>
                <td>{{ $u->role }}</td>
                <td>
                    @if($u->avatar)
                        <img src="{{ asset($u->avatar) }}" width="60" height="60" style="border-radius:50%;">
                    @else
                        <span class="text-muted">Aucun</span>
                    @endif
                </td>
                <td>
                    <a href="{{ route('usagers.edit', $u) }}" class="btn btn-primary">Modifier</a>

                    <form action="{{ route('usagers.destroy', $u->id) }}" method="POST" onsubmit="return confirm('Voulez-vous vraiment supprimer cet usager ?');">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn-delete" title="Supprimer l'usager">
        supprimer
    </button>
</form>

                </td>
            </tr>
            @endforeach
        </tbody>
    </table>

</div>
@endsection
