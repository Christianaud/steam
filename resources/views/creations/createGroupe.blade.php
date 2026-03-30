@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

<div class="container">
    <h1>Créer un groupe</h1>

    {{-- Messages d’erreur --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $erreur)
                    <li>{{ $erreur }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('groupes.store') }}" method="POST">
        @csrf

        {{-- Code --}}
        <div class="mb-3">
            <label class="form-label">Code du groupe</label>
            <input type="text" name="code" class="form-control"
                   value="{{ old('code') }}" placeholder="420-434-RI">
        </div>

        {{-- Nom --}}
        <div class="mb-3">
            <label class="form-label">Nom du groupe</label>
            <input type="text" name="nom" class="form-control"
                   value="{{ old('nom') }}" placeholder="Réalité virtuelle">
        </div>

        {{-- Session --}}
        <div class="mb-3">
            <label class="form-label">Session</label>
            <input type="text" name="session" class="form-control"
                   value="{{ old('session') }}" placeholder="Gr1, année 2025">
        </div>

        {{-- Professeur --}}
        <div class="mb-3">
            <label class="form-label">Professeur</label>
            <select name="prof_id" class="form-select">
                <option value="">-- Sélectionnez un professeur --</option>

                @foreach ($profs as $prof)
                    <option value="{{ $prof->id }}"
                        {{ old('prof_id') == $prof->id ? 'selected' : '' }}>
                        {{ $prof->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <button type="submit" class="btn btn-success">Créer le groupe</button>
    </form>
</div>

