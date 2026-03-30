@extends('layout.form')

@section('contenu')
<div class="container mt-4">

    <h1 class="mb-4">Modifier un usager</h1>

    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <form action="{{ route('usagers.update', $usager->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- Login --}}
        <div class="mb-3">
            <label class="form-label">Login</label>
            <input type="text" name="login" class="form-control" value="{{ old('login', $usager->login) }}">
        </div>

        {{-- Email --}}
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" value="{{ old('email', $usager->email) }}">
        </div>

        {{-- Mot de passe --}}
        <div class="mb-3">
            <label class="form-label">Mot de passe (laisser vide pour garder l'ancien)</label>
            <input type="password" name="password" class="form-control">
        </div>

        {{-- Confirmation --}}
        <div class="mb-3">
            <label class="form-label">Confirmer le mot de passe</label>
            <input type="password" name="password_confirmation" class="form-control">
        </div>

        {{-- Rôle --}}
        <div class="mb-3">
            <label class="form-label">Rôle</label>
            <select name="role" class="form-select">
                <option value="admin" {{ $usager->role == 'admin' ? 'selected' : '' }}>Admin</option>
                <option value="etudiant" {{ $usager->role == 'etudiant' ? 'selected' : '' }}>Étudiant</option>
                <option value="visiteur" {{ $usager->role == 'visiteur' ? 'selected' : '' }}>Visiteur</option>
            </select>
        </div>

        {{-- Avatar --}}
        <div class="mb-3">
            <label class="form-label">Avatar</label>
            <input type="file" name="avatar" class="form-control">

            @if($usager->avatar)
                <p class="mt-2">Avatar actuel :</p>
                <img src="{{ asset($usager->avatar) }}" alt="avatar" width="100" class="rounded">
            @endif
        </div>

        <button class="btn btn-primary">Modifier</button>

    </form>

</div>
@endsection
