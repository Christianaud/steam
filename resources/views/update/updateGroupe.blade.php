@extends('layout.form')

@section('title', 'Modifier un groupe')

@section('contenu')

<div class="container mt-4">

    <h1 class="mb-4">Modifier le groupe : {{ $groupe->nom }}</h1>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('groupes.update', $groupe) }}" method="POST">
        @csrf
        @method('PATCH')

        {{-- Code du groupe --}}
        <div class="mb-3">
            <label class="form-label">Code du groupe</label>
            <input type="text" name="code" class="form-control" value="{{ old('code', $groupe->code) }}">
        </div>

        {{-- Nom du groupe --}}
        <div class="mb-3">
            <label class="form-label">Nom du groupe</label>
            <input type="text" name="nom" class="form-control" value="{{ old('nom', $groupe->nom) }}">
        </div>

        {{-- Session --}}
        <div class="mb-3">
            <label class="form-label">Session</label>
            <input type="text" name="session" class="form-control" value="{{ old('session', $groupe->session) }}">
        </div>

        {{-- Prof associé --}}
        <div class="mb-3">
            <label class="form-label">Professeur</label>
            <select name="prof_id" class="form-select">
                <option value="">-- Aucun --</option>
                @foreach($profs as $prof)
                    <option value="{{ $prof->id }}" {{ $groupe->prof_id == $prof->id ? 'selected' : '' }}>
                        {{ $prof->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Bouton Modifier --}}
        <button type="submit"
                style="
                    background: linear-gradient(135deg, #3b82f6, #1e3a8a);
                    color:white;
                    padding:8px 20px;
                    border-radius:8px;
                    border:none;
                    font-weight:600;
                    cursor:pointer;
                    box-shadow:0 3px 8px rgba(0,0,0,0.35);
                    transition:0.2s ease-in-out;
                "
                onmouseover="this.style.background='linear-gradient(135deg, #60a5fa, #1e40af)'; this.style.transform='scale(1.05)'"
                onmouseout="this.style.background='linear-gradient(135deg, #3b82f6, #1e3a8a)'; this.style.transform='scale(1)'"
        >
            Modifier
        </button>

    </form>

</div>

@endsection
