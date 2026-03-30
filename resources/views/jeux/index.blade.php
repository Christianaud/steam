@extends('layout.app')

@section('titre', 'Liste des jeux')

@section('contenu')
<div style="background: black; color: white; padding: 20px; border: 2px solid red;">

@if(session('success'))
    <div style="position: fixed; top: 0; left: 0; width: 100%; background: green; color: white; padding: 20px; z-index: 99999;">
        SUCCÈS : {{ session('success') }}
    </div>
@endif

@if(session('debug'))
    <div class="alert alert-info">
        {{ session('debug') }}
    </div>
@endif

@auth
@if (count($jeux))
<section>

    <div class="carousel-container">
	    <div class="carousel-track">
		    @if (count($jeux))
			    @foreach($jeux as $jeu)
				    <a href="{{ route('jeux.show', [$jeu]) }}">
					    <div class="carousel-card">
						    <div class="card-image-container">
							    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="card-image">
							    <div class="game-type-badge">{{ $jeu->types?->nom}}</div>
						    </div>
						    <div class="card-content">
							    <h3 class="card-title text-xl font-bold text-cyan-400">{{ $jeu->titre }}</h3>
							    <p class="card-description"><i class="fas fa-calendar"></i> : {{ date('j F Y', strtotime($jeu->dateSortie)) }} </p>
                                <div class="note-badge">
                                    <i class="fas fa-award trophy-icon">: </i>
                                    <div class="circle-progress">
                                        <span class="note-value">{{ $jeu->note?->note ?? '0' }} % </span>
                                    </div>
                                </div>
						    </div>
					
						    <div class="tech-details">
							    @foreach ($jeu->modes as $mode)
								    <div class="tech-tag">{{ $mode->nom}}</div>
							    @endforeach
							    @foreach ($jeu->genres as $genre)
								    <div class="tech-tag">{{ $genre->nom}}</div>
							    @endforeach
							    <div class="tech-tag">+</div>
						    </div>
					    </div>
				    </a>
			    @endforeach
		    @else
			    <p>Aucun jeu trouvé.</p>
		    @endif
	    </div> 

	    <button class="carousel-button prev">
		    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6 m-20">
			    <path stroke-linecap="round" stroke-linejoin="round" d="M15.75 19.5 8.25 12l7.5-7.5" />
		    </svg>
	    </button>

	    <button class="carousel-button next">
		    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor" class="w-6 h-6">
			    <path stroke-linecap="round" stroke-linejoin="round" d="m8.25 4.5 7.5 7.5-7.5 7.5" />
		    </svg>
	    </button>

	    
	    <div class="carousel-indicators">
		    @for ($i = 0; $i < count($jeux); $i++)
			    <div class="indicator {{ $i === 0 ? 'active' : '' }}"></div>
		    @endfor
	    </div>
    </div>
</section>

<section class="alls-carousel-section">
    <h2 class="section-title"> <i class="fas fa-download"></i> Les Plus Téléchargés</h2>
    
    <div class="alls-carousel-container">
        <div class="alls-carousel-track">
            @foreach($jeuxPlusTelecharges as $rang => $jeu)
            <div class="alls-carousel-card">
                <div class="all-count-badge">
                    {{ $jeu->download_count }} téléchargements
                </div>
                
                <div class="all-card-image-container">
                    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="all-card-image">
                    <div class="all-image-overlay">
                        <h3 class="all-game-title">{{ $jeu->titre }}</h3>
                        
                        <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-info"> Voir plus</a>
                    </div>
                    <div class="all-rank-number">{{ $rang + 1 }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="alls-carousel-section">
    <h2 class="section-title"><i class="fas fa-clock"></i> Les Plus Recent</h2>
    
    <div class="alls-carousel-container">
        <div class="alls-carousel-track">
            @foreach($jeuxPlusRecents as $rang => $jeu)
            <div class="alls-carousel-card">
                <div class="all-count-badge">
                    {{ date('j F Y', strtotime($jeu->dateSortie)) }}
                </div>
                
                <div class="all-card-image-container">
                    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="all-card-image">
                    <div class="all-image-overlay">
                        <h3 class="all-game-title">{{ $jeu->titre }}</h3>
                        <br>
                        <a href="{{ route('jeux.show', [$jeu]) }}"class="btn btn-info" > Voir plus</a>
                    </div>
                    <div class="all-rank-number">{{ $rang + 1 }}</div>
                </div>
            </div>
            @endforeach
        </div>
        
    </div>
</section>

<section class="alls-carousel-section">
    <h2 class="section-title"><i class="fas fa-chess-queen"></i> Les mieux notés</h2>
    
    <div class="alls-carousel-container">
        <div class="alls-carousel-track">
            @foreach($jeuxMieuxNotes as $rang => $jeu)
            <div class="alls-carousel-card">
                <div class="all-count-badge">
                    {{ $jeu->moyenne_notes ? number_format($jeu->moyenne_notes, 1) : 'N/A' }} <i class="fa-solid fa-star"></i>
                </div>
                
                <div class="all-card-image-container">
                    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="all-card-image">
                    <div class="all-image-overlay">
                        <h3 class="all-game-title">{{ $jeu->titre }}</h3>
                        <br>
                        <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-info"> Voir plus</a>
                    </div>
                    <div class="all-rank-number">{{ $rang + 1 }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section>
    <div class="container py-5">
        <h2 class="section-title"> <i class="fas fa-arrow-down"></i> Les moins populaires</h2>
        
        <div class="table-responsive">
            <table class="table-jeux">
                <thead>
                    <tr>
                        <th width="20%">Rang</th>
                        <th width="40%">Jeu</th>
                        <th width="40%">Statistiques</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($jeuxMoinsPopulaires as $rang => $jeu)
                    <tr>
                        <td>
                            <div class="rang-badge">{{ $rang + 1 }}</div>
                        </td>
                        <td>
                            <div class="d-flex align-items-center">
                                <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="jeu-image me-3">
                                <div>
                                    <div class="jeu-titre">{{ $jeu->titre }}</div>
                                </div>
                            </div>
                        </td>
                        <td>
                            <div class="stats-container">
                                <div class="stat-item">
                                    <div class="stat-value"> {{ $jeu->moyenne_notes ? number_format($jeu->moyenne_notes, 1) : 'N/A' }} <i class="fa-solid fa-star"></i></div>
                                    <div class="stat-label">Note moyenne</div>
                                </div>
                                <div class="stat-item">
                                    <div class="stat-value">{{ $jeu->download_count ?? 0 }}</div>
                                    <div class="stat-label">Téléchargements</div>
                                </div>
                            </div>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</section>

<section class="alls-carousel-section">
    <h2 class="section-title"><i class="fas fa-gem"></i> Les Jeux à découvrir</h2>
    
    <div class="alls-carousel-container">
        <div class="alls-carousel-track">
            @foreach($jeuxADecouvrir as $jeu)
            <div class="alls-carousel-card">
                <div class="all-count-badge">
                    {{ $jeu->moyenne_notes ? number_format($jeu->moyenne_notes, 1) : 'N/A' }} <i class="fa-solid fa-star"></i><br>
                </div>
                
                <div class="all-card-image-container">
                    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="all-card-image">
                    <div class="all-image-overlay">
                        <h3 class="all-game-title">{{ $jeu->titre }}</h3>
                        <br>
                        <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-info"> Voir plus</a>
                    </div>
                    <div class="all-type-number">{{ $jeu->types?->nom }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="alls-carousel-section">
    <h2 class="section-title"><i class="fas fa-lock"></i> L'age de tous les jeux</h2>
    
    <div class="alls-carousel-container">
        <div class="alls-carousel-track">
            @foreach($jeuxAge as $jeu)
            <div class="alls-carousel-card">
                <div class="all-count-badge">
                    {{ $jeu->age }} ans<br>
                </div>
                
                <div class="all-card-image-container">
                    <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="all-card-image">
                    <div class="all-image-overlay">
                        <h3 class="all-game-title">{{ $jeu->titre }}</h3>
                        <br>
                        <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-info"> Voir plus</a>
                    </div>
                    <div class="all-type-number">{{ $jeu->types?->nom }}</div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<section class="games-section">
    <h2 class="section-title"><i class="fas fa-crosshairs"></i> Tous les jeux de tir à la première personne</h2>
    
    <div class="games-grid">
        @foreach($jeuxTireALaPremierePersonne as $jeu)
        <div class="game-card">
            <div class="card-image-container">
                <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="card-image">
            </div>
            <div class="card-title-container">
                <h3 class="game-title">{{ $jeu->titre }}</h3>
                <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-view">Voir plus</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="games-section">
    <h2 class="section-title"><i class="fas fa-building"></i> Tous les jeux AAA</h2>
    
    <div class="games-grid">
        @foreach($jeuxAAA as $jeu)
        <div class="game-card">
            <div class="cardImage-container">
                <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="card-image">
            </div>
            <div class="card-title-container">
                <h3 class="game-title">{{ $jeu->titre }}</h3>
                <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-view">Voir plus</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="games-section">
    <h2 class="section-title"><i class="fas fa-ghost"></i> Vous aimez la peur</h2>
    
    <div class="games-grid">
        @foreach($jeuxHorreur as $jeu)
        <div class="game-card">
            <div class="cardImage-container">
                <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="card-image">
            </div>
            <div class="card-title-container">
                <h3 class="game-title">{{ $jeu->titre }}</h3>
                <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-view">Voir plus</a>
            </div>
        </div>
        @endforeach
    </div>
</section>

<section class="games-section">
    <h2 class="section-title"><i class="fas fa-computer"></i> Jouez sur votre PC</h2>
    <div class="games-grid">
        @foreach($jeuxSurPC as $jeu)
        <div class="game-card">
            <div class="cardImage-container">
                <img src="{{ asset($jeu->media?->imagePrincipal) }}" alt="{{ $jeu->titre }}" class="card-image">
            </div>
            <div class="card-title-container">
                <h3 class="game-title">{{ $jeu->titre }}</h3>
                <a href="{{ route('jeux.show', [$jeu]) }}" class="btn btn-view">Voir plus</a>
            </div>
        </div>
        @endforeach
    </div>

<script src="{{ asset('js/pageAcceuil.js') }}"></script>
    @else
        <p>Il n'y a aucun jeu.</p>
    @endif

@else 
<h1 style="color: white; text-align: center;">Veuillez vous connecter!!</h1>

<div style="display: flex; justify-content: center; margin-top: 20px; margin-bottom: 350px; position: relative; z-index: 100;">
    <a href="{{ route('usagers.login') }}" class="btn btn-primary">
        Page de connexion
    </a>
</div>

@endauth
</div>
@endsection



