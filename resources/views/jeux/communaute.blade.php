@extends('layout.app')

@section('title', 'Communauté - Gamestream')

@section('contenu')

<div class="container mt-5" style="color:white; max-width:1000px;">

    <h1 style="font-size:40px; font-weight:800; margin-bottom:30px;">
        <i class="fa-solid fa-users"></i> Communauté Gamestream
    </h1>

    {{-- PROFS --}}
    <h2 style="font-size:28px; font-weight:700; margin-bottom:15px;">
        <i class="fa-solid fa-chalkboard-user"></i> Les professeurs
    </h2>

    <div style="display:flex; flex-wrap:wrap; gap:20px; margin-bottom:40px;">

        @forelse($profs as $prof)
        <div style="
            background:#1f2937;
            padding:20px;
            border-radius:12px;
            width:260px;
            box-shadow:0 3px 8px rgba(0,0,0,0.4);
            text-align:center;
            transition:.25s;
        "
        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 0 15px rgba(59,130,246,0.6)';"
        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 3px 8px rgba(0,0,0,0.4)';"
        >
            <i class="fa-solid fa-user-tie" style="font-size:40px; color:#3b82f6; margin-bottom:10px;"></i>

            <h3 style="font-size:20px; font-weight:700;">
                {{ $prof->nom }} {{ $prof->prenom }}
            </h3>

            <p style="color:#9ca3af; margin-top:5px;">Professeur</p>
        </div>
        @empty
            <p>Aucun professeur trouvé.</p>
        @endforelse

    </div>


    {{-- DEVELOPPEURS / ÉTUDIANTS --}}
    <h2 style="font-size:28px; font-weight:700; margin-bottom:15px;">
        <i class="fa-solid fa-code"></i> Les développeurs / étudiants
    </h2>

    <div style="display:flex; flex-wrap:wrap; gap:20px;">

        @forelse($developpeurs as $dev)
        <div style="
            background:#111827;
            padding:20px;
            border-radius:12px;
            width:260px;
            box-shadow:0 3px 8px rgba(0,0,0,0.4);
            text-align:center;
            transition:.25s;
        "
        onmouseover="this.style.transform='scale(1.05)'; this.style.boxShadow='0 0 15px rgba(16,185,129,0.6)';"
        onmouseout="this.style.transform='scale(1)'; this.style.boxShadow='0 3px 8px rgba(0,0,0,0.4)';"
        >

            <i class="fa-solid fa-user-graduate" style="font-size:40px; color:#10b981; margin-bottom:10px;"></i>

            <h3 style="font-size:20px; font-weight:700;">
                {{ $dev->nom }} {{ $dev->prenom }}
            </h3>

            <p style="color:#9ca3af; margin-top:5px;">
                Étudiant / Développeur
            </p>
        </div>
        @empty
            <p>Aucun étudiant trouvé.</p>
        @endforelse

    </div>

    <a href="{{ route('jeux.index') }}" class="container btn btn-info far fa-arrow-alt-circle-left" style="position: relative; z-index: 1000; margin-top:25px; margin-bottom:25px;" id="retourPagebtn">
        Retour 
    </a>
</div>

@endsection