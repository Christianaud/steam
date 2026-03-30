<link rel="stylesheet" href="{{ asset('style/pageZoom.css') }}">
@extends('layout.app')

@section('titre', 'Zoom')

@section('contenu')

@if(session('success'))
    <div style="position: fixed; top: 0; left: 0; width: 100%; background: green; color: white; padding: 20px; z-index: 99999;">
        🎉 SUCCÈS : {{ session('success') }}
    </div>
@endif

@auth
<div class="video-hero">
    
    <div class="absolute">
        <iframe 
            src="{{ $jeu->media->demoVideo }}?autoplay=1&mute=1&loop=1&controls=0&playlist={{ Str::after($jeu->media->demoVideo, 'embed/') }}&mute=1"
            frameborder="0"
            allow="autoplay; encrypted-media"
            allowfullscreen>
        </iframe>
    </div>
    
    
    <div class="absolute inset-0 bg-black bg-opacity-40"></div>
    
    <div class="hero-content">
        <h1 class="hero-title">{{ $jeu->titre }}</h1>
        <div class="hero-buttons">
            
        <a href="{{ route('jeux.telecharger', $jeu->id) }}" class="btn-primary">
            TÉLÉCHARGER 
        </a>
            <a href="{{ route('jeux.regarder', $jeu->id)}}" class="btn-secondary">
                REGARDER LA BANDE-ANNONCE
            </a>
        </div>
    </div>
</div>


<a href="{{ route('jeux.index') }}" class="container btn btn-info far fa-arrow-alt-circle-left" style="position: relative; z-index: 1000;" id="retourPagebtn">
    Retour 
</a>

    @php
        $user = Auth::user();
        $etudiant = $user ? $user->etudiant : null;
        $peutModifier = $user && ($user->role === 'admin' || ($user->role === 'etudiant' && $etudiant && $jeu->estDeveloppeur($etudiant)));
    @endphp

    @if(Auth::check())
        <p>Connecté</p>
        <p>Role exact : "{{ Auth::user()->role }}"</p>

    @endif
    @if($peutModifier)
        <form method="POST" action="{{route('jeux.destroy', [$jeu->id]) }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="container btn btn-danger" style="position: relative; z-index:1000;">Supprimer</button>
        </form>
    

        <a href="{{ route('jeux.edit', [$jeu]) }}" class="container btn btn-primary" style="position: relative; z-index:1000;"> Modifier </a>
    @endif

    <aside>
        <div class="container mx-auto py-8 mb-2">
            
            <div class="row g-0">
                <div class="col-md-8">
                    <div class="carousel-container">
                        <div id="gameCarousel" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="0" class="active" aria-current="true" aria-label="Image principale"></button>
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="1" aria-label="Image 1"></button>
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="2" aria-label="Image 2"></button>
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="3" aria-label="Image 3"></button>
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="4" aria-label="Image 4"></button>
                                <button type="button" data-bs-target="#gameCarousel" data-bs-slide-to="5" aria-label="Image 5"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="{{ asset($jeu->media->imagePrincipal) }}" class="d-block w-100" alt="{{ $jeu->titre }}">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset($jeu->media->image1) }}" class="d-block w-100" alt="{{ $jeu->titre }} - Image 1">
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset($jeu->media->image2) }}" class="d-block w-100" alt="{{ $jeu->titre }} - Image 2">
    
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset($jeu->media->image3) }}" class="d-block w-100" alt="{{ $jeu->titre }} - Image 3">
                                    
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset($jeu->media->image4) }}" class="d-block w-100" alt="{{ $jeu->titre }} - Image 4">
                                    
                                </div>
                                <div class="carousel-item">
                                    <img src="{{ asset($jeu->media->image5) }}" class="d-block w-100" alt="{{ $jeu->titre }} - Image 4">
                                    
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#gameCarousel" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Précédent</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#gameCarousel" data-bs-slide="next">
                                <span class="carousel-control-next-icon" aria-hidden="true"></span>
                                <span class="visually-hidden">Suivant</span>
                            </button>
                        </div>
                    </div>

                    <div class="thumbnails-container">
                        <img src="{{ asset($jeu->media->imagePrincipal) }}" class="thumbnail active" data-bs-target="#gameCarousel" data-bs-slide-to="0" alt="Miniature principale">
                        <img src="{{ asset($jeu->media->image1) }}" class="thumbnail" data-bs-target="#gameCarousel" data-bs-slide-to="1" alt="Miniature 1">
                        <img src="{{ asset($jeu->media->image2) }}" class="thumbnail" data-bs-target="#gameCarousel" data-bs-slide-to="2" alt="Miniature 2">
                        <img src="{{ asset($jeu->media->image3) }}" class="thumbnail" data-bs-target="#gameCarousel" data-bs-slide-to="3" alt="Miniature 3">
                        <img src="{{ asset($jeu->media->image4) }}" class="thumbnail" data-bs-target="#gameCarousel" data-bs-slide-to="4" alt="Miniature 4">
                        <img src="{{ asset($jeu->media->image5) }}" class="thumbnail" data-bs-target="#gameCarousel" data-bs-slide-to="5" alt="Miniature 5">
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="info-sidebar">
                        <div class="row">
                            <div class="col-6 mb-3">
                                <img src="{{ asset($jeu->media->logoJeu) }}" class="img-thumbnail" id="logo" alt="Logo {{ $jeu->titre }}"/>
                            </div>
                        </div>
                        
                        <table class="info-table">
                            <tr>
                                <td>Date de sortie</td>
                                <td>{{ date('j F Y', strtotime($jeu->dateSortie)) }}</td>
                            </tr>
                            <tr>
                                <td>Type</td>
                                <td>{{ $jeu->types?->nom }}</td>
                            </tr>
                            <tr>
                                <td>Développeurs</td>
                                <td>
                                    <div class="developers-list">
                                        @foreach ($jeu->developpeurs as $developpeur)
                                            <span class="developer-tag">
                                                {{ $developpeur->nom }} {{ $developpeur->prenom }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                            <tr>
                                <td>Superviseur</td>
                                    <td> {{ $jeu->groupe?->prof?->prenom }} {{ $jeu->groupe?->prof?->nom ?? 'Aucun superviseur assigné' }}</td>
                            </tr>
                            <tr>
                                <td>Note du superviseur</td>
                                    <td> {{ $jeu->note?->note }} / 100</td>
                            </tr>
                            <tr>
                                <td>Groupe</td>
                                <td>{{ $jeu->groupe?->session }} {{ $jeu->groupe?->code }} {{ $jeu->groupe?->nom }}</td>
                            </tr>
                            <tr>
                                <td>Plateformes</td>
                                <td>
                                    <div class="platforms-list">
                                        @foreach ($jeu->plateformes as $plateforme)
                                            @php
                                                switch ($plateforme->nom) {
                                                    case 'PC':
                                                        $icon = 'fa-computer';
                                                    break;
                                                    case 'PlayStation 4':
                                                    case 'PlayStation 5':
                                                        $icon = 'fa-playstation';
                                                    break;
                                                    case 'Xbox One':
                                                    case 'Xbox Series X/S':
                                                        $icon = 'fa-xbox';
                                                    break;
                                                    case 'Nintendo Switch':
                                                        $icon = 'fa-gamepad';
                                                    break;
                                                    case 'Android':
                                                        $icon = 'fa-android';
                                                    break;
                                                    case 'iOS':
                                                        $icon = 'fa-apple';
                                                    break;
                                                    case 'MacOS':
                                                        $icon = 'fa-apple';
                                                    break;
                                                    case 'Linux':
                                                        $icon = 'fa-linux';
                                                    break;
                                                    case 'Web':
                                                        $icon = 'fa-globe';
                                                    break;
                                                    default:
                                                        $icon = 'fa-question-circle';
                                                    break;
                                                }
                                            @endphp

                                            <span class="platform-tag">
                                                <i class="fab {{ $icon }}"></i> {{ $plateforme->nom }}
                                            </span>
                                        @endforeach
                                    </div>
                                </td>
                            </tr>
                        </table>
                    </div>
                </div>
            </div>
        </div>
    </aside>

    <article class="container" id="boxContainer">
        <div>
            <div class="game-description">
                <h2> A propos</h2>

                <p class="p-description">{{ $jeu-> description }}</p>
            </div>
            <table class="game-details-table">
                <thead>
                    <tr>
                        <th>Genres</th>
                        <th>Catégories</th>
                        <th>Modes</th>
                    </tr>
                </thead>
    <tbody>
        <tr>
            <td>
                @foreach ($jeu->genres as $genre)
                    <span class="span-details">{{ $genre->nom }}</span>
                @endforeach
            </td>
            <td>
                @foreach ($jeu->categories as $categorie)
                    <span class="span-details">{{ $categorie->nom }}</span>
                @endforeach
            </td>
            <td>
                
                @foreach ($jeu->modes as $mode)
                    <span class="span-details">{{ $mode->nom }}</span>
                @endforeach
            </td>
        </tr>
    </tbody>
</table>
        </div>

       

    </article>
<section class="commentaires-section">
    <h2>Commentaires</h2>

    <a href="{{ route('commentaires.create', ['jeu' => $jeu->id]) }}" class="btn btn-primary" style="position: relative; z-index: 1000;">
        Ajouter un commentaire
    </a>

    <div class="commentaires-container">
        @foreach($jeu->commentaires as $commentaire)
        <div class="commentaire-card">
            <div class="commentaire-header">
                <div class="user-avatar">
                    {{ strtoupper(substr($commentaire->usagers->email, 0, 1)) }}
                </div>
                <div class="user-info">
                    <h3 class="user-name">{{ $commentaire->usagers->email }}</h3>
                    <div class="etoiles"> Avis (
                        @for($i = 1; $i <= 5; $i++)
                            @if($i <= $commentaire->satisfactionEtoile)
                                <span class="etoile pleine">★</span>
                            @else
                                <span class="etoile vide">☆</span>
                            @endif
                        @endfor
                    )
                    </div>
                </div>
            </div>
            <div class="commentaire-content">
                <p class="contenu-p">"{{ $commentaire->contenu }}"</p>
            </div>

            @php
                $user = Auth::user();
            @endphp
            
            @if($user && ($user->role === 'admin' || $commentaire->usager_id === $user->id))
                <a href="{{ route('commentaires.edit', $commentaire->id) }}" style="position: relative; z-index: 1000;" class="container btn btn-success">
                    Modifier ce commentaire
                </a>
                <form action="{{ route('commentaires.destroy', $commentaire->id) }}" method="POST" style="display:inline;">
                    @csrf
                    @method('DELETE')
                    <button type="submit" style="position: relative; z-index: 1000;" class="container btn btn-danger">
                        Supprimer ce commentaire
                    </button>
                </form>
            @endif
        </div>
        @endforeach
    </div>
</section>

<script src="{{ asset('js/pageZoom.js') }}"></script>
@else 
<h1 style="color: white; text-align: center;">Veuillez vous connecter!!</h1>

<div style="display: flex; justify-content: center; margin-top: 20px; margin-bottom: 350px; position: relative; z-index: 100;">
    <a href="{{ route('usagers.login') }}" class="btn btn-primary">
        Page de connexion
    </a>
</div>



@endauth
@endsection