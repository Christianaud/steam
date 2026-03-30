@extends('layout.form')

@section('contenu')

@if(isset($errors) && $errors->any())
    <div class="alert alert-danger">
        @foreach($errors->all() as $error)
            <p>{{ $error }}</p>
        @endforeach
    </div>
@endif
<div class="container mt-4">

    <h1 class="mb-4">Créer un usager</h1>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <form action="{{ route('usagers.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- LOGIN --}}
        <label class="form-label">Login</label>
        <input type="text" name="login" class="form-control mb-3" value="{{ old('login') }}">
        @error('login') <div class="text-danger">{{ $message }}</div> @enderror

        {{-- EMAIL --}}
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control mb-3" value="{{ old('email') }}">
        @error('email') <div class="text-danger">{{ $message }}</div> @enderror

        {{-- PASSWORD --}}
        <label class="form-label">Mot de passe</label>
        <input type="password" name="password" class="form-control mb-3">
        @error('password') <div class="text-danger">{{ $message }}</div> @enderror

        {{-- ROLE --}}
        <label class="form-label">Rôle</label>
        <select name="role" class="form-control mb-3">
            <option value="visiteur">Visiteur</option>
            <option value="etudiant">Étudiant</option>
            <option value="admin">Admin</option>
        </select>
        @error('role') <div class="text-danger">{{ $message }}</div> @enderror

        {{-- AVATAR --}}
        <label class="form-label">Avatar (optionnel)</label>
        <input type="file" name="avatar" class="form-control mb-3">
        @error('avatar') <div class="text-danger">{{ $message }}</div> @enderror

        <button class="btn btn-primary">Créer l'usager</button>

    </form>

</div>
@endsection
