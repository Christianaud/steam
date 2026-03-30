@extends('layout.form')

@section('title', 'Créer un jeu')

@section('contenu')


<section>
<div class="container mt-5 position-relative" style="z-index: 1000">
    <h2 class="mb-4 text-center"> Créer un nouveau jeu</h2>

        @if($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

    <form action="{{ route('jeux.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        {{-- Titre --}}
        <div class="mb-3">
            <label for="titre" class="form-label">Titre du jeu</label>
            <input type="text" name="titre" id="titre" class="form-control" placeholder="Ex : Dark Adventure">
        </div>

        {{-- Description --}}
        <div class="mb-3">
            <label for="description" class="form-label">Description</label>
            <textarea name="description" id="description" rows="4" class="form-control" placeholder="Décris ton jeu ici..."></textarea>
        </div>

        {{-- Date de sortie --}}
        <div class="mb-3">
            <label for="dateSortie" class="form-label">Date de sortie</label>
            <input type="date" name="dateSortie" id="dateSortie" class="form-control">
        </div>

        {{-- URL de téléchargement --}}
        <div class="mb-3">
            <label for="url_telechargement" class="form-label">Lien de téléchargement</label>
            <input type="url" name="url_telechargement" id="url_telechargement" class="form-control" placeholder="https://exemple.com/mon-jeu">
        </div>

        {{-- Type de jeu --}}
        <div class="mb-4">
            <label for="type_id" class="form-label">Type de jeu</label>
            <select name="type_id" id="type_id" class="form-select">
                <option value="">-- Choisir un type --</option>
                @foreach($types as $type)
                    <option value="{{ $type->id }}">
                        {{ $type->nom }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Categorie--}}
        <div class="mb-4">
            <label class="form-label d-block">Catégories</label>
            <div class="row">
                @foreach($categories as $categorie)
                    <div class="col-md-4"> 
                        <div class="form-check">
                            <input class="form-check-input" type="checkbox"
                                name="categories_jeux[]"
                                value="{{ $categorie->id }}">
                            <label for="categorie_id" class="form-label">{{ $categorie->nom }}</label>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Genre --}}
        <div class="mb-4">
            <label class="form-label d-block">Genres</label>
            <div class="row">
                @foreach($genres as $genre)
                    <div class="col-md-4">
                        <input class="form-check-input" type="checkbox"
                            name="genres_jeux[]"
                            value="{{ $genre->id }}">
                        <label for="genre_id" class="form-label">{{ $genre->nom }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Modes --}}
        <div class="mb-4">
            <label class="form-label d-block">Modes</label>
            <div class="row">
                @foreach($modes as $mode)
                    <div class="col-md-4">
                        <input class="form-check-input" type="checkbox"
                            name="modes_jeux[]"
                            value="{{ $mode->id }}">
                        <label for="genre_id" class="form-label">{{ $mode->nom }}</label>
                    </div>
                @endforeach
            </div>
        </div>

        {{--Plateformes--}}
        <div class="mb-4">
            <label class="form-label d-block">Plateformes</label>
            <div class="d-flex flex-wrap gap-3">
                @foreach($plateformes as $plateforme)
                    <input class="form-check-input" type="checkbox"
                        name="plateformes_jeux[]"
                        value="{{ $plateforme->id }}">
                    <label for="plateforme_id" class="form-label">{{ $plateforme->nom }}</label>
                @endforeach
            </div>
        </div>
        
        {{-- Sélection du groupe --}}
<div class="mb-4">
    <label for="groupe_id" class="form-label"> Sélectionner votre groupe</label>
    <select name="groupe_id" id="groupe_id" class="form-select" onchange="updateDeveloppeurs()">
        <option value="">-- Choisir un groupe --</option>
        @foreach($groupes as $groupe)
            <option value="{{ $groupe->id }}" data-etudiants='@json($groupe->etudiants)'>
                {{ $groupe->nom }} {{ $groupe->code }} ( {{ $groupe->session }} )
                {{ $groupe->prof?->prenom }} {{ $groupe->prof?->nom }}
            </option>
        @endforeach
    </select>
</div>

{{-- Liste des développeurs --}}
<div class="mb-4">
    <label class="form-label d-block">Développeurs</label>
    <div class="d-flex flex-wrap gap-3" id="developpeursContainer"></div>
</div>


{{-- Note --}}
<div class="mb-4">
    <label for="note" class="form-label">Note (0-100)</label>
    <input type="number" id="note" name="note" class="form-control" min="0" max="100" placeholder="Note entre 0 et 100">
    <small class="text-muted">Entrez seulement le chiffre (ex: 91)</small>
</div>

<h4 class="text-white">Médias du jeu</h4>
    <div class="mb-3">
        <label class="form-label">Image principale</label>
        <input type="file" name="imagePrincipal" class="form-control">

        <label class="form-label mt-2">Images secondaires</label>
        <input type="file" name="image1" class="form-control mb-1">
        <input type="file" name="image2" class="form-control mb-1">
        <input type="file" name="image3" class="form-control mb-1">
        <input type="file" name="image4" class="form-control mb-1">
        <input type="file" name="image5" class="form-control mb-1">

        <label class="form-label mt-2">Vidéo de démonstration</label>
        <input type="text" name="demoVideo" class="form-control" value="{{ old('demoVideo') }}" placeholder="https://youtube.com/...">
        <label class="form-label mt-2">Logo du jeu</label>
        <input type="file" name="logoJeu" class="form-control">
    </div>
<script>
function updateDeveloppeurs() {
    const select = document.getElementById('groupe_id');
    const container = document.getElementById('developpeursContainer');

    container.innerHTML = ''; // Vide les anciennes checkboxes

    const selectedOption = select.options[select.selectedIndex];
    if (!selectedOption.value) return;

    const etudiants = JSON.parse(selectedOption.getAttribute('data-etudiants'));

    etudiants.forEach(ele => {
        const checkbox = document.createElement('input');
        checkbox.type = 'checkbox';
        checkbox.name = 'jeux_etudiants[]';
        checkbox.value = ele.id;
        checkbox.classList.add('form-check-input');

        const label = document.createElement('label');
        label.textContent = ele.nom + ' ' + ele.prenom;
        label.classList.add('form-label');
        label.style.marginRight = '10px';

        container.appendChild(checkbox);
        container.appendChild(label);
    });
}
</script>



        {{-- Bouton d’envoi --}}
        <div class="text-center">
            <button type="submit" class="btn btn-primary btn-lg">
                Enregistrer le jeu
            </button>
        </div>
    </form>
</div>
</section>
@endsection
