<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('style/pageAcceuil.css') }}">
    <!-- CSS -->
    <title>@yield('titre')</title>
</head>
<body>

<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-light" style="background-color:rgba(7, 159, 247, 0.62);">
    <div class="container-fluid">
      <a class="navbar-brand" href="#"></a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarSupportedContent" aria-controls="navbarSupportedContent" aria-expanded="false" aria-label="Toggle navigation">
      <span class="navbar-toggler-icon"></span>
    </button>
    <div class="collapse navbar-collapse" id="navbarSupportedContent">
      <ul class="navbar-nav me-auto mb-2 mb-lg-0">
        <li class="nav-item">
          <a class="nav-link active" aria-current="page" href="#">Acceuil</a>
        </li>
        <li class="nav-item">
          <a class="nav-link" href="#">Link</a>
        </li>
        <li class="nav-item dropdown">
          <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown" aria-expanded="false">
            Dropdown
          </a>
          <ul class="dropdown-menu" aria-labelledby="navbarDropdown">
            <li><a class="dropdown-item" href="#">Action</a></li>
            <li><a class="dropdown-item" href="#">Another action</a></li>
            <li><hr class="dropdown-divider"></li>
            <li><a class="dropdown-item" href="#">Something else here</a></li>
          </ul>
        </li>
        <li class="nav-item">
          <a class="nav-link disabled" href="#" tabindex="-1" aria-disabled="true">Disabled</a>
        </li>
      </ul>
      <form class="d-flex">
        <input class="form-control me-2" type="search" placeholder="Search" aria-label="Search">
        <button class="btn btn-outline-success" type="submit">Search</button>
      </form>
    </div>
  </div>
</nav>

<header>
    Profitez - en 
</header>

@yield('contenu')


    <footer style="background-color:#1a1a1a; color:#ccc; padding:40px 20px; font-family:'Segoe UI', sans-serif;">
  <div style="max-width:1200px; margin:auto; display:flex; flex-wrap:wrap; justify-content:space-between;">
    
    <!-- Logo et slogan -->
    <div style="flex:1 1 250px; margin-bottom:20px;">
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
        <button type="submit" style="padding:10px 20px; background:#ff4c4c; border:none; border-radius:4px; color:#fff;">S'inscrire</button>
      </form>
    </div>

  </div>
</footer>



<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>