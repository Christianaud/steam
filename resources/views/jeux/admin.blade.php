<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title> Professeur - Administrateur </title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="{{ asset('style/pageAdmin.css') }}">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/css/bootstrap.min.css" rel="stylesheet">

@if(session('success'))
    <div id="success-alert" style="position: fixed; top: 0; left: 0; width: 100%; background: green; color: white; padding: 20px; z-index: 99999;">
        <i class="fas fa-check-circle"></i>
        SUCCÈS : {{ session('success') }}
    </div>
    <script>
        setTimeout(() => {
            document.getElementById('success-alert').style.display = 'none';
        }, 3000); // disparaît après 3 secondes
    </script>
@endif

</head>
<body>
    <div id="wrapper">
        <div class="overlay"></div>

        <!-- Sidebar -->
        <nav class="navbar fixed-top" id="sidebar-wrapper" role="navigation">
            <ul class="nav sidebar-nav">
                <div class="sidebar-header">
                    <div class="sidebar-brand">
                        <a href="#">      Privilège</a>
                    </div>
                </div>

                <!-- Vue d'ensemble -->
                <li><a href="#home">Vue d'ensemble</a></li>

                <!-- Gestion des ajouts -->
                <li class="dropdown">
                    <a href="#add" class="dropdown-toggle" data-toggle="dropdown">Gestionnaires des ajouts <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">Ajout</div>
                        <a href="{{ route('jeux.create') }}" class="btn btn-neon m-1">Ajouter un jeu</a>
                        <a href="{{ route('categories.create') }}" class="btn btn-neon m-1">Ajouter une catégorie</a>
                        <a href="{{ route('genres.create') }}" class="btn btn-neon m-1">Ajouter un genre</a>
                        <a href="{{ route('modes.create') }}" class="btn btn-neon m-1">Ajouter un mode</a>
                        <a href="{{ route('plateformes.create') }}" class="btn btn-neon m-1">Ajouter une plateforme</a>
                        <a href="{{ route('types.create') }}" class="btn btn-neon m-1">Ajouter un type</a>
                    </ul>
                </li>

                <!-- Gestion des modifications -->
                <li class="dropdown">
                    <a href="#edit" class="dropdown-toggle" data-toggle="dropdown">Gestionnaires des modifications <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">Modifications</div>
                        <a href="{{ route('categories.edit') }}" class="btn btn-neon m-1">Modifier une catégorie</a>
                        <a href="{{ route('genres.edit') }}" class="btn btn-neon m-1">Modifier un genre</a>
                        <a href="{{ route('modes.edit') }}" class="btn btn-neon m-1">Modifier un mode</a>
                        <a href="{{ route('plateformes.edit') }}" class="btn btn-neon m-1">Modifier une plateforme</a>
                    </ul>
                </li>

                <!-- Gestion des suppressions -->
                <li class="dropdown">
                    <a href="#supp" class="dropdown-toggle" data-toggle="dropdown">Gestionnaires des suppressions <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">Suppressions</div>
                        <a href="{{ route('categories.allerVersSupprimerCategorie') }}" class="btn btn-neon m-1">Supprimer une catégorie</a>
                        <a href="{{ route('genres.allerVersSupprimerGenre') }}" class="btn btn-neon m-1">Supprimer un genre</a>
                        <a href="{{ route('groupes.allerVersSupprimerGroupe') }}" class="btn btn-neon m-1">Supprimer un groupe</a>
                        <a href="{{ route('modes.allerVersSupprimerMode') }}" class="btn btn-neon m-1">Supprimer un mode</a>
                        <a href="{{ route('plateformes.allerVersSupprimerPlateforme') }}" class="btn btn-neon m-1">Supprimer une plateforme</a>
                        <a href="{{ route('types.allerVersSupprimerType') }}" class="btn btn-neon m-1">Supprimer un type</a>
                        <a href="{{ route('profs.allerVersSupprimerProf') }}" class="btn btn-neon m-1">Supprimer un prof</a>
                        <a href="{{ route('etudiants.show') }}" class="btn btn-neon m-1">Supprimer un étudiant</a>
                    </ul>
                </li>

                <li class="dropdown">
                    <a href="#supp" class="dropdown-toggle" data-toggle="dropdown">usagers<span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header"> usagers</div>
                        <a href="{{ route('usagers.index') }}" class="btn btn-neon m-1">CRUD usagers</a>
                    </ul>
            </li>

             <li class="dropdown">
                    <a href="#supp" class="dropdown-toggle" data-toggle="dropdown"> gestion des groupes <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">groupes</div>
                        <a href="{{ route('groupes.index') }}" class="btn btn-neon m-1">CRUD groupes</a>
                    </ul>
            </li>

             <li class="dropdown">
                <a href="#supp" class="dropdown-toggle" data-toggle="dropdown"> gestion des étudiants <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">etudiant</div>
                        <a href="{{ route('etudiants.show') }}" class="btn btn-neon m-1">CRUD etudiant</a>
                    </ul>
            </li>

            <li class="dropdown">
                <a href="#supp" class="dropdown-toggle" data-toggle="dropdown"> gestion des profs <span class="caret"></span></a>
                    <ul class="dropdown-menu animated fadeInLeft" role="menu">
                        <div class="dropdown-header">profs</div>
                        <a href="{{ route('profs.index') }}" class="btn btn-neon m-1">CRUD profs</a>
                    </ul>
            </li>
            </ul>
        </nav>
        <!-- /#sidebar-wrapper -->

        <!-- Page Content -->
        <div id="page-content-wrapper">
            <button type="button" class="hamburger animated fadeInLeft is-closed" data-toggle="offcanvas">
                <span class="hamb-top"></span>
                <span class="hamb-middle"></span>
                <span class="hamb-bottom"></span>
            </button>
            
            @php
                $usager = Auth::user();
            @endphp
            <div class="container-fluid">
                <!-- En-tête de page -->
                <div class="page-header">
                    <h1 class="page-title"> Bienvenu cher {{ $usager->email }}</h1>
                    <p class="page-subtitle">Gestion complète de votre plateforme de jeux</p>
                </div>
                
                <!-- Statistiques admin -->
                <h2 class="section-title">Statistiques des usagers</h2>
                <div class="admin-stats">
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="stat-number">{{ $nbUsagers }}</div>
                        <div class="stat-text">Utilisateurs </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-circle"></i>
                        </div>
                        <div class="stat-number">{{ $nbProfs }}</div>
                        <div class="stat-text">profs </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-user-friends"></i>
                        </div>
                        <div class="stat-number">{{ $nbEtudiants }}</div>
                        <div class="stat-text">Etudiant </div>
                    </div>
                    
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-users-cog"></i>
                        </div>
                        <div class="stat-number">{{ $nbGroupes }}</div>
                        <div class="stat-text">Groupes</div>
                    </div>
                    
                </div>

                <h2 class="section-title">Statistiques des jeux</h2>
                <div class="admin-stats">
                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-gamepad"></i>
                        </div>
                        <div class="stat-number">{{ $nbJeux }}</div>
                        <div class="stat-text">Jeux enregistrés</div>
                    </div>
                    


                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-download"></i>
                        </div>
                        <div class="stat-number">{{ $nbTelechargements }}</div>
                        <div class="stat-text">téléchargements </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <div class="stat-number">{{ $moyenneSatisfaction }} / 5</div>
                        <div class="stat-text"> Taux de satisfaction </div>
                    </div>

                    <div class="stat-card">
                        <div class="stat-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <div class="stat-number">{{ $moyenneNoteSuperviseur }} %</div>
                        <div class="stat-text"> Notes des superviseurs </div>
                    </div>

                </div>
                
                <!-- Jeux récents - style de l'image -->
                <h2 class="section-title">Jeux Récemment Ajoutés</h2>
                
                <div class="row">
                @foreach($jeuxNouvelAjoutes as $jeu)
                    <div class="col-md-6">
                        <div class="game-card">
                            <h3 class="game-title">{{ $jeu->titre }}</h3>
                            <h4 class="game-subtitle">{{ $jeu->types?->nom}}</h4>
                            <div class="game-date">{{ date('j F Y', strtotime($jeu->dateSortie)) }}</div>
                            <div class="game-score score-90"> {{ $jeu->note?->note }}</div>
                            <div class="game-stats">
                                <div class="stat">
                                    <div class="stat-value">{{ $jeu->groupe?->session }} {{ $jeu->groupe?->code }}</div>
                                    <div class="stat-label">Groupe</div>
                                </div>
                                <div class="stat">
                                    <div class="stat-value"> {{ $jeu->groupe?->prof?->nom }}  {{ $jeu->groupe?->prof?->prenom }} </div>
                                    <div class="stat-label"> Prof </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
                </div>
                
                <!-- Section "Les Plus Téléchargés" -->
                <div class="downloads-section">
                    <h2 class="section-title">Les nouveaux usagers</h2>
                    
                    @foreach($nouveauUtilisateurs as $rang => $usager)
                    <div class="download-item">
                        <div class="download-rank">{{ $rang + 1 }}</div>
                        <div class="download-info">
                            <div class="download-name">{{ $usager->email }}</div>
                            <div class="download-category">{{ $usager->role }}</div>
                        </div>
                    </div>
                    @endforeach
                    
                    
                </div>
                
                <!-- Actions rapides admin -->
                <div class="row mt-5">
                    <div class="col-md-12">
                        <h2 class="section-title">Actions Rapides</h2>
                        <div class="text-center">
                            <a href="{{ route('jeux.create') }}" class="btn btn-neon btn-lg">
                                <i class="fas fa-plus-circle"></i> Ajouter un Nouveau Jeu
                            </a>
                            <a href="{{ route('usagers.create') }}" class="btn btn-neon btn-lg">
                                <i class="fas fa-user-plus"></i> Ajouter un Utilisateur
                            </a>
                            <a href="{{ route('jeux.index') }}" class="btn btn-neon btn-lg">
                                <i class="fas fa-arrow-left"></i> Retour 
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <!-- /#page-content-wrapper -->
    </div>
    <!-- /#wrapper -->

    <!-- Scripts -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@3.4.1/dist/js/bootstrap.min.js"></script>
    <script>
        $(document).ready(function () {
            var trigger = $('.hamburger'),
                overlay = $('.overlay'),
                isClosed = false;

            trigger.click(function () {
                hamburger_cross();
            });

            function hamburger_cross() {
                if (isClosed) {
                    overlay.hide();
                    trigger.removeClass('is-open').addClass('is-closed');
                    isClosed = false;
                } else {
                    overlay.show();
                    trigger.removeClass('is-closed').addClass('is-open');
                    isClosed = true;
                }
            }

            $('[data-toggle="offcanvas"]').click(function () {
                $('#wrapper').toggleClass('toggled');
            });
            
            // Initialiser les dropdowns Bootstrap
            $('.dropdown-toggle').dropdown();
            
            // Animation pour les cartes de jeux
            $('.game-card').hover(
                function() {
                    $(this).css('transform', 'translateY(-5px)');
                },
                function() {
                    $(this).css('transform', 'translateY(0)');
                }
            );
        });
    </script>
</body>
</html>