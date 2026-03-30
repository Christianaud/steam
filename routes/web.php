<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsagersController;
use App\Http\Controllers\JeuxController;
use App\Http\Controllers\ZoomController;
use App\Http\Controllers\ModesController;
use App\Http\Controllers\GenresController;
use App\Http\Controllers\CategoriesController;
use App\Http\Controllers\PlateformesController;
use App\Http\Controllers\GroupesController;
use App\Http\Controllers\TypesController;
use App\Http\Controllers\ProfsController;
use App\Http\Controllers\EtudiantsController;
use App\Http\Controllers\CommentairesController;
use App\Http\Controllers\Api\UsagerAPIController;
use App\Http\Controllers\ProfilController;
use App\Http\Middleware\RoleMiddleware;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/jeux', 
[JeuxController::class, 'index'])->name('jeux.index');// pour faire les routes à tout jamais

// Affiche le formulaire de login
Route::get('/login', [UsagersController::class, 'showLoginForm'])->name('usagers.showLoginForm');

// Traite les informations de login
Route::post('/login', [UsagersController::class, 'login'])->name('usagers.login');

// Déconnecte l'usager
Route::post('/logout', [UsagersController::class, 'logout'])->name('usagers.logout');

// lien pour ajouter les jeux
Route::get('/jeux/creation', [JeuxController::class, 'create'])->name('jeux.create')->middleware('auth')->middleware('web');
Route::post('/jeux', [JeuxController::class, 'store'])->name('jeux.store')->middleware('auth')->middleware('web');

//Lien de page zoom
Route::get('/jeux/{jeu}', [ZoomController::class, 'show'])->name('jeux.show');

// lien vers téléchargement
Route::get('/jeux/{id}/telecharger', [JeuxController::class, 'telecharger'])->name('jeux.telecharger')->middleware('auth');

// lien vers vidéo youtube
Route::get('/jeux/{id}/regarder', [JeuxController::class, 'regarderBA'])->name('jeux.regarder')->middleware('auth');

// lien vers la page admin
Route::get('/administrer', [JeuxController::class, 'administrer'])->name('jeux.administrer')->middleware(RoleMiddleware::class.':admin')->middleware('auth'); // ca marche

//lien pour aller vers la communauté
Route::get('/communaute', [JeuxController::class, 'communaute'])->name('jeux.communaute');

// lien pour aller vers profil
Route::middleware(['auth'])->group(function () {
    Route::get('/profil', [ProfilController::class, 'show'])->name('jeux.profil');
    Route::post('/profil', [ProfilController::class, 'update'])->name('jeux.profil.update');
});

// lien pour aller vers la page a propos
Route::get('/apropos', [JeuxController::class, 'aPropos'])->name('jeux.aPropos');

// lien vers ajouter mode
Route::get('/modes/creation', [ModesController::class, 'create'])->name('modes.create')->middleware('auth');
Route::post('/modes', [ModesController::class, 'store'])->name('modes.store')->middleware('auth');

// lien pour ajouter genre
Route::get('/genres/creation', [GenresController::class, 'create'])->name('genres.create')->middleware('auth');
Route::post('/genres', [GenresController::class, 'store'])->name('genres.store')->middleware('auth');

// lien pour ajouter catégorie
Route::get('/categories/creation', [CategoriesController::class, 'create'])->name('categories.create')->middleware('auth');
Route::post('/categories', [CategoriesController::class, 'store'])->name('categories.store')->middleware('auth');

// lien pour ajouter plateformes
Route::get('/plateformes/creation', [PlateformesController::class, 'create'])->name('plateformes.create')->middleware('auth');
Route::post('/plateformes', [PlateformesController::class, 'store'])->name('plateformes.store')->middleware('auth');

// lien pour ajouter un groupe
Route::get('/groupes/creation', [GroupesController::class, 'create'])->name('groupes.create')->middleware('auth');
Route::post('/groupes', [GroupesController::class, 'store'])->name('groupes.store')->middleware('auth');

//lien pour ajouter un type
Route::get('/types/creation', [TypesController::class, 'create'])->name('types.create')->middleware('auth');
Route::post('/types', [TypesController::class, 'store'])->name('types.store')->middleware('auth');

// lien pour ajouter un prof
Route::get('/profs/creation', [ProfsController::class, 'create'])->name('profs.create')->middleware('auth');
Route::post('/profs', [ProfsController::class, 'store'])->name('profs.store')->middleware('auth');

// lien pour ajouter un étudiant
Route::get('/etudiants/creation', [EtudiantsController::class, 'create'])->name('etudiants.create')->middleware('auth');
Route::post('/etudiants', [EtudiantsController::class, 'store'])->name('etudiants.store')->middleware('auth');

// lien pour ajouter un commenataire
Route::get('/commentaires/creation/{jeu}', [CommentairesController::class, 'create'])->name('commentaires.create');
Route::post('/commentaires', [CommentairesController::class, 'store'])->name('commentaires.store')->middleware('auth');

// lien pour modifier un jeu
Route::get('/jeux/{jeu}/modifier', [JeuxController::class, 'edit'])->name('jeux.edit');
Route::patch('/jeux/{jeu}/modifier', [JeuxController::class, 'update'])->name('jeux.update');

// lien pour modifier un commentaire
Route::get('/commentaires/{commentaire}/modifier', [CommentairesController::class, 'edit'])->name('commentaires.edit');
Route::patch('/commentaires/{commentaire}/modifier', [CommentairesController::class, 'update'])->name('commentaires.update');

// lien pour modifier le nom d'une catégorie
Route::get('/categories/modifier',[CategoriesController::class, 'edit'])->name('categories.edit');
Route::patch('/categories/{categorie}/modifier', [CategoriesController::class, 'update'])->name('categories.update');

// lien pour modifier le nom d'une genre
Route::get('/genres/modifier', [GenresController::class, 'edit'])->name('genres.edit');
Route::patch('/genres/{genre}/modifier', [GenresController::class, 'update'])->name('genres.update');

// lien pour modifier le nom d'une mode
Route::get('/modes/modifier', [ModesController::class, 'edit'])->name('modes.edit');
Route::patch('/modes/{mode}/modifier', [ModesController::class, 'update'])->name('modes.update');

// lien pour modifier le nom d'une plateforme
Route::get('/plateformes/modifier', [PlateformesController::class, 'edit'])->name('plateformes.edit');
Route::patch('/plateformes/{plateforme}/modifier', [PlateformesController::class, 'update'])->name('plateformes.update');

// lien pour faire le delete de jeu
Route::delete('/jeux/{id}', [JeuxController::class, 'destroy'])->name('jeux.destroy')->middleware('auth');

// lien pour supprimer un genre
Route::get('/genres/delete', [GenresController::class, 'allerVersSupprimer'])->name('genres.allerVersSupprimerGenre');
Route::delete('/genres/{id}', [GenresController::class, 'destroy'])->name('genres.destroy');

// lien pour supprimer un commentaire
Route::delete('/commentaires/{id}', [CommentairesController::class, 'destroy'])->name('commentaires.destroy');

// lien pour supprimer un mode
Route::get('/modes/delete', [ModesController::class, 'allerVersSupprimer'])->name('modes.allerVersSupprimerMode');
Route::delete('/modes/{id}', [ModesController::class, 'destroy'])->name('modes.destroy');

// lien pour supprimer un categorie
Route::get('/categories/delete', [CategoriesController::class, 'allerVersSupprimer'])->name('categories.allerVersSupprimerCategorie');
Route::delete('/categories/{id}', [CategoriesController::class, 'destroy'])->name('categories.destroy');

// lien pour supprimer un plateforme
Route::get('/plateformes/delete', [PlateformesController::class, 'allerVersSupprimer'])->name('plateformes.allerVersSupprimerPlateforme');
Route::delete('/plateformes/{id}', [PlateformesController::class, 'destroy'])->name('plateformes.destroy');

// lien pour supprimer un groupe
Route::get('/groupes/delete', [GroupesController::class, 'allerVersSupprimer'])->name('groupes.allerVersSupprimerGroupe');
Route::delete('/groupes/{id}', [GroupesController::class, 'destroy'])->name('groupes.destroy');

// lien pour supprimer un type
Route::get('/types/delete',[TypesController::class, 'allerVersSupprimer'])->name('types.allerVersSupprimerType');
Route::delete('/types/{id}',[TypesController::class , 'destroy'])->name('types.destroy');

// lien pour supprimer un prof
Route::get('/profs/delete', [ProfsController::class, 'allerVersSupprimer'])->name('profs.allerVersSupprimerProf');
Route::delete('/profs/{id}', [ProfsController::class, 'destroy'])->name('profs.destroy');

Route::get('/etudiants/montrer', [EtudiantsController::class, 'show'])->name('etudiants.show');
// Afficher le formulaire de modification
Route::get('/etudiants/{etudiant}/modifier', [EtudiantsController::class, 'edit'])->name('etudiants.edit');
Route::patch('/etudiants/{etudiant}', [EtudiantsController::class, 'update'])->name('etudiants.update');
Route::delete('/etudiants/{etudiant}', [EtudiantsController::class, 'destroy'])->name('etudiants.destroy');

// GROUPES
Route::get('/groupes/montrer', [GroupesController::class, 'index'])->name('groupes.index');
Route::get('/groupes/{groupe}/modifier', [GroupesController::class, 'edit'])->name('groupes.edit');
Route::patch('/groupes/{groupe}', [GroupesController::class, 'update'])->name('groupes.update');

// TYPES
Route::get('/types/montrer', [GroupesController::class, 'index'])->name('types.index');
Route::get('/types/{type}/modifier', [TypesController::class, 'edit'])->name('types.edit');
Route::patch('/types/{type}', [TypesController::class, 'update'])->name('types.update');

// PROFS
Route::get('/profs/montrer', [ProfsController::class, 'index'])->name('profs.index');
Route::get('/profs/{prof}/modifier', [ProfsController::class, 'edit'])->name('profs.edit');
Route::patch('/profs/{prof}', [ProfsController::class, 'update'])->name('profs.update');

// ÉTUDIANTS
Route::get('/etudiants/montrer', [EtudiantsController::class, 'show'])->name('etudiants.show');
Route::get('/etudiants/{etudiant}/modifier', [EtudiantsController::class, 'edit'])->name('etudiants.edit');
Route::patch('/etudiants/{etudiant}', [EtudiantsController::class, 'update'])->name('etudiants.update');

// lien pour ajouter un usager
Route::get('/usagers/create', [UsagersController::class, 'create'])->name('usagers.create');
Route::post('/usagers', [UsagersController::class, 'store'])->name('usagers.store');


Route::get('/usagers', [UsagersController::class, 'index'])->name('usagers.index');
Route::get('/usagers/{usager}/modifier', [UsagersController::class, 'edit'])->name('usagers.edit');

Route::patch('/usagers/{usager}', [UsagersController::class, 'update'])->name('usagers.update');

Route::delete('/usagers/{usager}', [UsagersController::class, 'destroy'])
    ->name('usagers.destroy')
    ->middleware('role:admin'); 

Route::get('/demoAPI', function () { 
    return view('jeux.demoAPI');
});

Route::get('/register', [UsagersController::class, 'showRegisterForm'])->name('usagers.showRegisterForm');
// Traitement du formulaire
Route::post('/register', [UsagersController::class, 'register'])->name('usagers.register');
