@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')

<div class="container mt-4">
    @if(isset($errors) && $errors->any())
        <div class="alert alert-danger">
            @foreach($errors->all() as $error)
                <p>{{ $error }}</p>
            @endforeach
        </div>
    @endif

    <h1 class="mb-4">Modifier le jeu : {{ $jeu->titre }}</h1>

    <form action="{{ route('jeux.update', [$jeu]) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PATCH')

        {{-- TITRE --}}
        <div class="mb-3">
            <label class="form-label">Titre du jeu</label>
            <input type="text" name="titre" class="form-control" value="{{ $jeu->titre }}" required>
        </div>

        {{-- DATE SORTIE --}}
        <div class="mb-3">
            <label class="form-label">Date de sortie</label>
            <input type="date" name="dateSortie" class="form-control" value="{{ $jeu->dateSortie }}" required>
        </div>

        {{-- TYPE --}}
        <div class="mb-3">
            <label class="form-label">Type</label>
            <select name="type_id" class="form-select">
                @foreach($types as $type)
                    <option value="{{ $type->id }}" {{ $jeu->types?->id == $type->id ? 'selected' : '' }}>
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">url de url_telechargement</label>
            <input type="url" name="url_telechargement" class="form-control" value="{{ $jeu->url_telechargement }}" required>
        </div>

        {{-- DÉVELOPPEURS --}}
        <div class="mb-3">
            <label class="form-label">Développeurs</label>
            <select name="developpeurs[]" class="form-select" multiple>
                @foreach($developpeurs as $dev)
                    <option value="{{ $dev->id }}" 
                        @if($jeu->developpeurs->contains($dev->id)) selected @endif>
                        {{ $dev->prenom }} {{ $dev->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- SUPERVISEUR --}}
        <div class="mb-3">
            <label class="form-label">Superviseur (prof du groupe)</label>
            <select name="groupe_id" class="form-select">
                @foreach($groupes as $groupe)
                    <option value="{{ $groupe->id }}" {{ $jeu->groupe_id == $groupe->id ? 'selected' : '' }}>
                        {{ $groupe->session }} - {{ $groupe->code }} ({{ $groupe->prof?->prenom }} {{ $groupe->prof?->nom }})
                    </option>
                @endforeach
            </select>
        </div>

        {{-- PLATEFORMES --}}
        <div class="mb-3">
            <label class="form-label">Plateformes</label>
            <select name="plateformes[]" class="form-select" multiple>
                @foreach($plateformes as $p)
                    <option value="{{ $p->id }}" 
                        @if($jeu->plateformes->contains($p->id)) selected @endif>
                        {{ $p->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- GENRES / CATÉGORIES / MODES --}}
        <div class="row">
            <div class="col-md-4 mb-3">
                <label class="form-label">Genres</label>
                <select name="genres[]" class="form-select" multiple>
                    @foreach($genres as $genre)
                        <option value="{{ $genre->id }}" 
                            @if($jeu->genres->contains($genre->id)) selected @endif>
                            {{ $genre->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Catégories</label>
                <select name="categories[]" class="form-select" multiple>
                    @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" 
                            @if($jeu->categories->contains($cat->id)) selected @endif>
                            {{ $cat->nom }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="col-md-4 mb-3">
                <label class="form-label">Modes de jeu</label>
                <select name="modes[]" class="form-select" multiple>
                    @foreach($modes as $mode)
                        <option value="{{ $mode->id }}" 
                            @if($jeu->modes->contains($mode->id)) selected @endif>
                            {{ $mode->nom }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>

        {{-- DESCRIPTION --}}
        <div class="mb-3">
            <label class="form-label">Description</label>
            <textarea name="description" class="form-control" rows="4">{{ $jeu->description }}</textarea>
        </div>

        {{-- VIDÉO DEMO --}}
        <div class="mb-3">
            <label class="form-label">Vidéo YouTube (embed URL)</label>
            <input type="text" name="demoVideo" class="form-control" value="{{ $jeu->media->demoVideo }}">
        </div>

        {{-- IMAGES --}}
        <h4 class="mt-4">Images</h4>

        <div class="mb-3">
            <label>Image Principale</label>
            <input type="file" name="imagePrincipal" class="form-control">
            <small>Actuel : {{ $jeu->media->imagePrincipal }}</small>
        </div>

        <div class="row">
            @for ($i = 1; $i <= 5; $i++)
            <div class="col-md-4 mb-2">
                <label>Image {{ $i }}</label>
                <input type="file" name="image{{ $i }}" class="form-control">
                <small>Actuel : {{ $jeu->media->{'image'.$i} }}</small>
            </div>
            @endfor
        </div>

        {{-- LOGO --}}
        <div class="mb-3">
            <label>Logo du jeu</label>
            <input type="file" name="logoJeu" class="form-control">
            <small>Actuel : {{ $jeu->media->logoJeu }}</small>
        </div>

        <button type="submit" class="btn btn-success">Mettre à jour</button>

        <a href="{{ route('jeux.show', $jeu->id) }}" class="btn btn-secondary">
            Annuler
        </a>
    </form>
</div>
@endsection
