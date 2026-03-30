@extends('layout.form')

@section('contenu')
<h1>Liste des types</h1>

<table>
    <tr>
        <th>ID</th>
        <th>Nom</th>
        <th>Actions</th>
    </tr>

    @foreach($types as $type)
    <tr>
        <td style="color:white;">{{ $type->id }}</td>
        <td style="color:white;">{{ $type->nom }}</td>
        <td>
            <a href="{{ route('types.edit', $type) }}"
               style="background: linear-gradient(135deg, #3b82f6, #1e3a8a);
        color: white;
        padding: 8px 18px;
        border-radius: 8px;
        text-decoration: none;
        font-weight: 600;
        box-shadow: 0 3px 8px rgba(0,0,0,0.35);
        transition: 0.2s ease-in-out;
        display: inline-block;">
                Modifier
            </a>
        </td>
    </tr>
    @endforeach
</table>
@endsection
