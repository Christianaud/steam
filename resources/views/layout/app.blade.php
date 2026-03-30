<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style/pageAcceuil.css') }}">
    <link rel="shortcut icon" type="image/x-icon" href="{{ asset('image/pageAcceuilImage/reseau.png') }}">
    <title>@yield('titre')</title>
</head>
<body>

<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-light" style="background-color:rgba(7, 159, 247, 0.62);">
    <div class="container-fluid">
      <a class="navbar-brand" href="#">
        <img src="{{ asset('image/pageAcceuilImage/reseau.png') }}" 
          alt="Logo" 
          width="32" 
          height="32"
          class="d-inline-block align-text-top">
      </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">GameStream</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="{{ route('jeux.communaute') }}"> Communauté </a>
        </li>

        <li class="nav-item">
          <a class="nav-link" href="{{ route('jeux.aPropos') }}">Bibliothèque</a>
        </li>
        
        <li class="nav-item">
          <a class="nav-link" href="{{ route('jeux.aPropos') }}">A propos</a>
        </li>
        
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Privilège
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li>
              <a class="dropdown-item" href="{{ route('jeux.administrer') }}">
                Administrateur
              </a>
            </li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Caché</a>
        </li>
      </ul>

      <li class="nav-item" style="display:flex; align-items:center; gap:12px;">

    {{-- Mon profil --}}
    <a class="nav-link"
       href="{{ route('jeux.profil') }}"
       style="
            display:flex;
            align-items:center;
            gap:6px;
            font-weight:600;
            color:#cbd5e1;
            padding:8px 14px;
            border-radius:8px;
            transition: all 0.3s ease;
            background: transparent;
        "
        onmouseover="this.style.color='#38bdf8'; this.style.background='rgba(56, 189, 248, 0.15)'; this.style.transform='scale(1.07)';"
        onmouseout="this.style.color='#cbd5e1'; this.style.background='transparent'; this.style.transform='scale(1)';"
    >
        <i class="fa-solid fa-user-circle" style="font-size:18px;"></i>
        Mon profil
    </a>

    {{-- Déconnexion --}}
    <form method="POST" action="{{ route('usagers.logout') }}" style="margin:0;">
        @csrf
        <button type="submit"
            style="
                display:flex;
                align-items:center;
                gap:8px;
                background: linear-gradient(135deg, #0ea5e9, #0284c7);
                padding:8px 18px;
                border-radius:30px;
                color:white;
                font-weight:700;
                cursor:pointer;
                box-shadow: 0 0 8px #0284c7;
                border:none;
                font-size:15px;
                transition: all 0.3s ease;
            "
            onmouseover="this.style.background='linear-gradient(135deg, #3b82f6, #2563eb)'; this.style.boxShadow='0 0 20px #3b82f6'; this.style.transform='scale(1.1)';"
            onmouseout="this.style.background='linear-gradient(135deg, #0ea5e9, #0284c7)'; this.style.boxShadow='0 0 8px #0284c7'; this.style.transform='scale(1)';"
        >
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none"
                 stroke="white" stroke-width="2.5" stroke-linecap="round"
                 stroke-linejoin="round"
                 style="filter:drop-shadow(0 0 5px rgba(255,255,255,0.6));">
                <path d="M12 2v10"></path>
                <path d="M5.5 7A8.5 8.5 0 1 0 18.5 7"></path>
            </svg>
            Déconnexion
        </button>
    </form>

</li>

</form>

    </div>
  </div>
</nav>

<header>
    🎮 Plongez dans l'aventure !
</header>

@yield('contenu')


    <footer style=" padding:40px 20px; font-family:'Segoe UI', sans-serif;">
  <div style="max-width:1200px; margin:auto; display:flex; flex-wrap:wrap; justify-content:space-between;">
    
    <!-- Logo et slogan -->
    <div style="flex:1 1 250px; margin-bottom:20px;">
      <img src="{{ asset('image/pageAcceuilImage/reseau.png') }}" 
          alt="Logo" 
          width="32" 
          height="32"
          class="d-inline-block align-text-top">
      <h2 style="color:#fff;">GameStream</h2>
      <p>Joue. Streame. Domine.</p>
      <p style="font-size:14px; color:#777;">© 2025 GameStream Inc. Tous droits réservés.</p>
    </div>

    <!-- Navigation -->
    <div style="flex:1 1 200px; margin-bottom:20px;">
      <h4 style="color:#fff;">Navigation</h4>
      <ul style="list-style:none; padding:0;">
        <li><a href="/about" style="color:#ccc; text-decoration:none;">À propos</a></li>
        <li><a href="/support" style="color:#ccc; text-decoration:none;">Support</a></li>
        <li><a href="/terms" style="color:#ccc; text-decoration:none;">Conditions d'utilisation</a></li>
        <li><a href="/privacy" style="color:#ccc; text-decoration:none;">Confidentialité</a></li>
        <li> <a href="{{ url('docs') }}"
       class="text-blue-300 hover:text-blue-500 transition"
       target="_blank"
       style="position: relative; z-index: 1000;">
       API → Ressources
    </a></li>
      </ul>
    </div>

    <!-- Réseaux sociaux -->
    <div style="flex:1 1 200px; margin-bottom:20px;">
      <h4 style="color:#fff;">Suivez-nous</h4>
      <div style="display:flex; gap:15px;">
        <a href="https://twitter.com/GameStream" target="_blank"><img src="{{ asset('image/pageAcceuilImage/X.png') }}" alt="Twitter" width="24"></a>
        <a href="https://discord.gg/GameStream" target="_blank"><img src="{{ asset('image/pageAcceuilImage/discord.png') }}" alt="Discord" width="24"></a>
        <a href="https://twitch.tv/GameStream" target="_blank"><img src="{{ asset('image/pageAcceuilImage/twitch.png') }}" alt="Twitch" width="24"></a>
        <a href="https://youtube.com/GameStream" target="_blank"><img src="{{ asset('image/pageAcceuilImage/youtube.png') }}" alt="YouTube" width="24"></a>
      </div>
    </div>

    <!-- Newsletter -->
    <div style="flex:1 1 300px; margin-bottom:20px;">
      <h4 style="color:#fff;">Newsletter</h4>
      <p>Ne rate aucune actu, tournois ou drops exclusifs.</p>
      <form>
        <input type="email" placeholder="Votre e-mail" style="padding:10px; border:none; border-radius:4px; margin-right:10px;">
        <button type="submit" style="padding:10px 20px; background:#fff; border:none; border-radius:4px; color:dark;">S'inscrire</button>
      </form>
    </div>

  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>