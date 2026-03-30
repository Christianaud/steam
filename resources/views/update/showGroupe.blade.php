@extends('layout.form')

@section('title', 'Liste des groupes')

@section('contenu')

<div class="container mt-4">

    <h1 class="mb-4">Tous les groupes</h1>

    {{-- Bouton Ajouter --}}
    <div class="mb-3">
        <a href="{{ route('groupes.create') }}"
           style="
                background: linear-gradient(135deg, #10b981, #047857);
                color:white;
                padding:8px 18px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
                box-shadow:0 3px 8px rgba(0,0,0,0.35);
                transition:0.2s;
           "
           onmouseover="this.style.background='linear-gradient(135deg, #34d399, #065f46)'; this.style.transform='scale(1.05)';"
           onmouseout="this.style.background='linear-gradient(135deg, #10b981, #047857)'; this.style.transform='scale(1)';"
        >
            Ajouter un groupe
        </a>
    </div>

    {{-- Tableau des groupes --}}
    <table style="width:100%; border-collapse: collapse; margin-top:10px;">
        <tr style="background-color:#1f2937; color:white;">
            <th style="padding:10px; text-align:left;">Code</th>
            <th style="padding:10px; text-align:left;">Nom</th>
            <th style="padding:10px; text-align:left;">Session</th>
            <th style="padding:10px; text-align:left;">Prof</th>
            <th style="padding:10px; text-align:left;">Actions</th>
        </tr>

        @foreach($groupes as $groupe)
        <tr style="border-bottom:1px solid #374151; color:white;">
            <td style="padding:10px;">{{ $groupe->code }}</td>
            <td style="padding:10px;">{{ $groupe->nom }}</td>
            <td style="padding:10px;">{{ $groupe->session }}</td>
            <td style="padding:10px;">{{ $groupe->prof?->nom }} {{ $groupe->prof?->prenom }}</td>
            <td style="padding:10px;">

                {{-- Modifier --}}
                <a href="{{ route('groupes.edit', $groupe) }}"
                   style="
                        background: linear-gradient(135deg, #3b82f6, #1e3a8a);
                        color:white;
                        padding:6px 14px;
                        border-radius:6px;
                        text-decoration:none;
                        font-weight:600;
                        margin-right:5px;
                        display:inline-block;
                        box-shadow:0 2px 5px rgba(0,0,0,0.3);
                        transition:0.2s;
                   "
                   onmouseover="this.style.background='linear-gradient(135deg, #60a5fa, #1e40af)'; this.style.transform='scale(1.05)';"
                   onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #1e3a8a)'; this.style.transform='scale(1)';"
                >
                    Modifier
                </a>

                {{-- Supprimer --}}
                <form action="{{ route('groupes.destroy', $groupe->id) }}" method="POST" style="display:inline-block;">
                    @csrf
                    @method('DELETE')
                    <button type="submit"
                        style="
                            background: linear-gradient(135deg, #ef4444, #991b1b);
                            color:white;
                            padding:6px 14px;
                            border-radius:6px;
                            border:none;
                            font-weight:600;
                            cursor:pointer;
                            box-shadow:0 2px 5px rgba(0,0,0,0.3);
                            transition:0.2s;
                        "
                        onmouseover="this.style.background='linear-gradient(135deg, #f87171, #7f1d1d)'; this.style.transform='scale(1.05)';"
                        onmouseout="this.style.background='linear-gradient(135deg, #ef4444, #991b1b)'; this.style.transform='scale(1)';">
                        Supprimer
                    </button>
                </form>

            </td>
        </tr>
        @endforeach

    </table>

</div>

@endsection
