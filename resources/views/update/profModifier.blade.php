@extends('layout.form')

@section('title', 'Modifier un prof')

@section('contenu')

<div class="container mt-4" style="color:white;">

    <h1 class="mb-4">Modifier le prof</h1>

    {{-- Formulaire --}}
    <form action="{{ route('profs.update', $prof->id) }}" method="POST" style="max-width:500px;">
        @csrf
        @method('PATCH')

        {{-- Nom --}}
        <label class="form-label" style="font-weight:600;">Nom :</label>
        <input type="text" name="nom" value="{{ old('nom', $prof->nom) }}"
               style="
                    width:100%;
                    padding:10px;
                    margin-bottom:15px;
                    border-radius:6px;
                    border:1px solid #4b5563;
                    background:#111827;
                    color:white;
               ">
        @error('nom')
            <div style="color:#f87171; margin-bottom:10px;">{{ $message }}</div>
        @enderror

        {{-- Prénom --}}
        <label class="form-label" style="font-weight:600;">Prénom :</label>
        <input type="text" name="prenom" value="{{ old('prenom', $prof->prenom) }}"
               style="
                    width:100%;
                    padding:10px;
                    margin-bottom:15px;
                    border-radius:6px;
                    border:1px solid #4b5563;
                    background:#111827;
                    color:white;
               ">
        @error('prenom')
            <div style="color:#f87171; margin-bottom:10px;">{{ $message }}</div>
        @enderror

        {{-- Bouton Mettre à jour --}}
        <button type="submit"
            style="
                background: linear-gradient(135deg, #3b82f6, #1e3a8a);
                color:white;
                padding:10px 20px;
                border:none;
                border-radius:8px;
                font-weight:600;
                cursor:pointer;
                transition:0.2s;
                box-shadow:0 3px 8px rgba(0,0,0,0.35);
            "
            onmouseover="this.style.background='linear-gradient(135deg, #60a5fa, #1e40af)'; this.style.transform='scale(1.05)';"
            onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #1e3a8a)'; this.style.transform='scale(1)';">
            Mettre à jour
        </button>

        {{-- Bouton Retour --}}
        <a href="{{ route('profs.index') }}"
           style="
                margin-left:10px;
                background: linear-gradient(135deg, #6b7280, #374151);
                color:white;
                padding:10px 20px;
                border-radius:8px;
                text-decoration:none;
                font-weight:600;
                transition:0.2s;
                box-shadow:0 3px 8px rgba(0,0,0,0.35);
           "
           onmouseover="this.style.background='linear-gradient(135deg, #9ca3af, #4b5563)'; this.style.transform='scale(1.05)';"
           onmouseout="this.style.background='linear-gradient(135deg, #6b7280, #374151)'; this.style.transform='scale(1)';">
            Annuler
        </a>

    </form>

</div>
@endsection
