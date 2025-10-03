@extends('layout.app')

@section('titre', 'Liste des jeux')

@section('contenu')


<div class="carousel-container">
	<div class="carousel-track">
		@if (count($jeux))
			@foreach($jeux as $jeu)
				<div class="carousel-card">
					<div class="card-image-container">
						<img src="{{ $jeu->image }}" alt="{{ $jeu->titre }}" class="card-image">
						<div class="game-type-badge">sport</div>
					</div>
					<div class="card-content">
						<h3 class="card-title text-xl font-bold text-cyan-400">{{ $jeu->titre }}</h3>
						<p class="card-description"><i class="fas fa-calendar"></i> : {{ $jeu->dateSortie }}</p>
						<p class="card-entreprise"><i class="far fa-address-card"></i> : {{ $jeu->created_by }}</p>
						<div class="card-stars">
							<div class="d-flex align-items-center">
								<i class="fas fa-star text-warning"></i>
								<i class="fas fa-star text-warning"></i>
								<i class="fas fa-star text-warning"></i>
								<i class="far fa-star text-warning"></i>
								<i class="far fa-star text-warning"></i>
							</div>
						</div>
					</div>
					<div class="tech-details">
						<div class="tech-tag">Simulation</div>
						<div class="tech-tag">Jeu Solo</div>
						<div class="tech-tag">Multijoueur</div>
						<div class="tech-tag">JcJ</div>
						<div class="tech-tag">+</div>
					</div>
				</div>
			@endforeach
		@else
			<p>Aucun jeu trouvé.</p>
		@endif
	</div> <!-- Fin de .carousel-track -->

	<!-- Boutons navigation (hors de la boucle) -->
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

	<!-- Indicateurs (aussi hors de la boucle) -->
	<div class="carousel-indicators">
		@for ($i = 0; $i < count($jeux); $i++)
			<div class="indicator {{ $i === 0 ? 'active' : '' }}"></div>
		@endfor
	</div>
</div>

<script src="{{ asset('js/pageAcceUil.js') }}"></script>


@endsection