@extends('layout.app')

@section('title', 'À propos - Gamestream')

@section('contenu')

<div class="container mt-5" style="color:white; max-width:850px;">

       <h1 style="font-size:42px; font-weight:800; 
               background: linear-gradient(135deg, #10b981, #3b82f6);
               -webkit-background-clip: text;
               -webkit-text-fill-color: transparent;">
        À propos de Gamestream
    </h1>

    <p style="font-size:18px; margin-top:15px; line-height:1.6;">
        <strong>Gamestream</strong> est un site de jeu vidéo qui aide à gérer les profs, les groupes 
        et leurs développeurs. Notre but est de rendre l’organisation simple, rapide 
        et agréable.
    </p>

    <hr style="border-color:#374151; margin:30px 0;">

    {{-- Vision --}}
    <h2 style="font-size:26px; font-weight:700;">
        <i class="fa-solid fa-bullseye"></i> Notre vision
    </h2>
    <p style="font-size:17px; line-height:1.6;">
        Nous voulons offrir un espace moderne où tout est centralisé : profs, groupes, développeurs
        sessions et jeux. Une plateforme claire, efficace et amusante à utiliser.
    </p>

    {{-- Fonctionnalités --}}
    <h2 style="font-size:26px; font-weight:700; margin-top:30px;">
        <i class="fa-solid fa-puzzle-piece"></i> Ce que fait Gamestream
    </h2>

    <ul style="font-size:17px; line-height:1.8; margin-left:20px;">
        <li><i class="fa-solid fa-users"></i> Gestion simple des jeux et étudiants</li>
        <li><i class="fa-solid fa-users"></i> Gestion simple des profs et groupes</li>
        <li><i class="fa-solid fa-calendar"></i> Télecharger les jeux </li>
        <li><i class="fa-solid fa-bolt"></i> Interface rapide et intuitive</li>
        <li><i class="fa-solid fa-layer-group"></i> Toutes les infos des jeux au même endroit</li>
        <li><i class="fa-solid fa-check-circle"></i> Utilisation facile pour tout le monde</li>
    </ul>

    {{-- Valeurs --}}
    <h2 style="font-size:26px; font-weight:700; margin-top:35px;">
        <i class="fa-solid fa-star"></i> Nos valeurs
    </h2>

    <div style="display:flex; gap:20px; flex-wrap:wrap;">

        <div style="background:#1f2937; padding:20px; border-radius:10px; flex:1; min-width:220px;">
            <h3 style="color:#10b981; font-size:20px; font-weight:700;">
                <i class="fa-solid fa-lightbulb"></i> Innovation
            </h3>
            <p style="font-size:15px;">Créer des outils modernes et utiles.</p>
        </div>

        <div style="background:#1f2937; padding:20px; border-radius:10px; flex:1; min-width:220px;">
            <h3 style="color:#3b82f6; font-size:20px; font-weight:700;">
                <i class="fa-solid fa-hand-peace"></i> Simplicité
            </h3>
            <p style="font-size:15px;">Tout est pensé pour être clair et facile.</p>
        </div>

        <div style="background:#1f2937; padding:20px; border-radius:10px; flex:1; min-width:220px;">
            <h3 style="color:#f59e0b; font-size:20px; font-weight:700;">
                <i class="fa-solid fa-shield-halved"></i> Fiabilité
            </h3>
            <p style="font-size:15px;">Une plateforme stable et efficace.</p>
        </div>

    </div>

    <hr style="border-color:#374151; margin:40px 0;">

    {{-- Contact --}}
    <h2 style="font-size:26px; font-weight:700;">
        <i class="fa-solid fa-envelope"></i> Contact
    </h2>

    <p style="font-size:17px; line-height:1.6; margin-top:10px;">
        Si tu as une question ou une idée, tu peux nous écrire.
    </p>

    <p style="font-size:17px; margin-top:5px;">
        <i class="fa-solid fa-at"></i>
        <a href="mailto:nirylanjachristianaud@gmail.com" style="color:#3b82f6; text-decoration:none;">
            nirylanjachristianaud@gmail.com
        </a>
    </p>

    <a href="{{ route('jeux.index') }}" class="container btn btn-info far fa-arrow-alt-circle-left" style="position: relative; z-index: 1000; margin-top:25px; margin-bottom:25px; " id="retourPagebtn">
    Retour 
</a>
</div>
@endsection
