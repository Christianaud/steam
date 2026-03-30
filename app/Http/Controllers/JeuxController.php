<?php

namespace App\Http\Controllers;
use App\Models\Type;
use App\Models\Groupe;
use App\Models\Categorie;
use App\Models\Genre;
use App\Models\Mode;
use App\Models\Plateforme;
use App\Models\Etudiant;
use App\Models\Prof;
use App\Models\Jeu;
use App\Models\Media;
use App\Models\Note;
use App\Models\Commentaire;

use Illuminate\Support\Facades\Auth;

use Illuminate\Support\Facades\Log;
use Illuminate\Http\Request;
use App\Models\Usager;
use Illuminate\View\View;
use PHPUnit\Metadata\Group;

class JeuxController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $jeux = Jeu::all();

        // plus téléchargées
        $jeuxPlusTelecharges = Jeu::orderBy('download_count', 'desc')
                                ->limit(10) 
                                ->get();
    
        // récents
        $jeuxPlusRecents = Jeu::orderBy('dateSortie', 'desc')
                                ->limit(10)
                                ->get();

        // Jeux mieux notés (moyenne satisfactionEtoile) par les usagers
        $jeuxMieuxNotes = Jeu::withCount(['commentaires as nombre_notes'])
                                ->withAvg('commentaires as moyenne_notes', 'satisfactionEtoile')
                                ->having('nombre_notes', '>=', 2) 
                                ->orderByDesc('moyenne_notes')
                                ->limit(10)
                                ->get();

        // Moins populaires
        $jeuxMoinsPopulaires = Jeu::withAvg('commentaires as moyenne_notes', 'satisfactionEtoile')
                                ->withCount(['commentaires as nb_notes'])
                                ->orderBy('download_count', 'asc')
                                ->orderBy('moyenne_notes', 'asc')
                                ->limit(10)
                                ->get();

        //jeu à découvrir (en ordre random)
        $jeuxADecouvrir = Jeu::select('jeux.*') 
                                ->join('types', 'jeux.type_id', '=', 'types.id') 
                                ->withAvg('commentaires as moyenne_notes', 'satisfactionEtoile') 
                                ->inRandomOrder() 
                                ->orderBy('moyenne_notes', 'desc') 
                                ->limit(10)
                                ->get();

        // age de jeu
        $jeuxAge=Jeu::selectRaw('*, YEAR(NOW())-YEAR(dateSortie) as age')
                                ->orderBy('age', 'desc')
                                ->get();  
        
        //FPS
        $jeuxTireALaPremierePersonne = Jeu::select('jeux.*', 'types.nom as type_nom')
                                ->join('types', 'jeux.type_id', '=', 'types.id')
                                ->where('types.nom', 'Jeux de tir à la première personne')
                                ->get();

        // AAA                        
        $jeuxAAA = Jeu::select('jeux.*') 
                        ->distinct()
                        ->join('categories_jeux', 'jeux.id', '=', 'categories_jeux.jeu_id')
                        ->join('categories', 'categories_jeux.categorie_id', '=', 'categorie_id')
                        ->where('categories.nom', 'AAA')
                        ->get();

        // horreur
        $jeuxHorreur= Jeu::select('jeux.*')
                        ->distinct()
                        ->join('genres_jeux', 'jeux.id','=','genres_jeux.jeu_id')
                        ->join('genres', 'genres_jeux.jeu_id','=', 'genre_id')
                        ->where('genres.nom', 'Horreur')
                        ->get();

        // jeu sur PC
        $jeuxSurPC= Jeu::select('jeux.*')
                        ->distinct()
                        ->join('plateformes_jeux', 'jeux.id', '=', 'plateformes_jeux.jeu_id')
                        ->join('plateformes', 'plateformes_jeux.jeu_id', '=', 'plateforme_id')
                        ->where('plateformes.nom', 'PC')
                        ->limit(10)
                        ->get();
                        
        return View('jeux.index', compact('jeux', 'jeuxPlusTelecharges', 'jeuxPlusRecents', 'jeuxMieuxNotes', 'jeuxMoinsPopulaires', 'jeuxADecouvrir', 'jeuxAge', 'jeuxTireALaPremierePersonne', 'jeuxAAA', 'jeuxHorreur', 'jeuxSurPC'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {

        $types=Type::orderBy('nom')->get();
        
        $categories = Categorie::orderBy('nom')->get();
        $genres= Genre::orderBy('nom')->get();
        $modes=Mode::orderBy('nom')->get();
        $plateformes=Plateforme::orderBy('nom')->get();
        $developpeurs=Etudiant::select('nom', 'prenom', 'groupe_id')->get();
        $profs=Prof::select('nom', 'prenom')->get();
        $groupes = Groupe::with(['prof', 'etudiants'])->get();
        $notes = Note::select('note', 'prof_id', 'jeu_id')->get();
        $medias= Media::select('imagePrincipal', 'image1', 'image2', 'image3', 'image4', 'image5', 'demoVideo', 'logoJeu', 'jeu_id')->get();

        return view('jeux.create', compact('types','groupes','categories', 'genres', 'modes', 'plateformes', 'developpeurs', 'profs', 'notes', 'medias'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        try{
            $jeu= new Jeu ($request-> all());
            $jeu->save(); 
            
            // Attacher les relations many-to-many
            if ($request->has('categories_jeux')) {
                $jeu->categories()->attach($request->categories_jeux);
            }

            if ($request->has('genres_jeux')) {
                $jeu->genres()->attach($request->genres_jeux);
            }

            if ($request->has('modes_jeux')) {
                $jeu->modes()->attach($request->modes_jeux);
            }   

            if ($request->has('plateformes_jeux')) {
                $jeu->plateformes()->attach($request->plateformes_jeux);
            }

            if ($request->has('jeux_etudiants')) {
                $jeu->developpeurs()->attach($request->jeux_etudiants);
            }

            // Gestion des médias
            $mediaData = [];

            // On gère l'upload si présent
            foreach (['imagePrincipal', 'image1', 'image2', 'image3', 'image4', 'image5', 'logoJeu'] as $champ) {
                if ($request->hasFile($champ)) {
                    $uploadedFile = $request->file($champ);

                    $nomFichierUnique = 
                    str_replace(' ', '_', $jeu->titre)
                    . '-' . $champ . '-' . uniqid()
                    . '.' . $uploadedFile->extension();

                    try {
                        $request->$champ->move(public_path('image/pageAcceuilImage'),$nomFichierUnique);
                        $mediaData[$champ] = 'image/pageAcceuilImage/' .$nomFichierUnique;
                    } catch (\Symfony\Component\HttpFoundation\File\Exception\FileException $e) {
                        Log::error("Erreur lors du téléversement du fichier. ", [$e]);
                    }
                    
                }
            }
        
            if ($request->filled('demoVideo')) {
                $mediaData['demoVideo'] = $request->demoVideo;
            }
    
            if (!empty($mediaData)) {
                $media = $jeu->media()->create($mediaData);
                Log::debug('Media créé:', ['media_id' => $media->id, 'jeu_id' => $jeu->id]);
            }

            if ($request->filled('note') && $request->has('groupe_id')) {
                $groupe = \App\Models\Groupe::find($request->groupe_id);
    
                if ($groupe && $groupe->prof) {
                    $jeu->note()->create([
                        'note' => $request->note,
                        'prof_id' => $groupe->prof->id, 
                        'jeu_id' => $jeu->id
                    ]);
                }
            }
            Log::debug('Jeu créé avec succès:', ['jeu_id' => $jeu->id]);

        } catch(\Throwable $e) {
            Log::debug($e);
        }
        return redirect()->route('jeux.administrer')->with('success', 'Le jeu a été créé avec succès');
    }

    /**
     * Display the specified resource.
     */
    public function show(Jeu $jeu){
        return view('jeux.zoom', compact('jeu'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Jeu $jeu)
    {
        $types = Type::all();
        $plateformes = Plateforme::all();
        $genres = Genre::all();
        $categories = Categorie::all();
        $modes = Mode::all();
        $groupes = Groupe::all();
        $developpeurs = Etudiant::all();

        return View('Update.jeuModifier', compact('jeu', 'types', 'plateformes', 'genres', 'categories', 'modes', 'groupes', 'developpeurs'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Jeu $jeu)
    {
        // modifier le jeu
        try{
            $jeu->titre = $request->titre;
            $jeu->description = $request->description;
            $jeu->dateSortie = $request->dateSortie;
            $jeu->url_telechargement = $request->url_telechargement;
            $jeu->groupe_id = $request->groupe_id;
            $jeu->type_id = $request->type_id;

            $jeu->save();

            $jeu->categories()->sync($request->categories_jeux);

            $jeu->genres()->sync($request->genres_jeux);

            $jeu->modes()->sync($request->modes_jeux);

            $jeu->plateformes()->sync($request->plateformes_jeux);

            $jeu->media = $request->media;

            if ($request->jeux_etudiants) {
                $jeu->developpeurs()->sync($request->jeux_etudiants);
            } else {
                $jeu->developpeurs()->detach();
            }

            return redirect()
                ->route('jeux.index')
                ->with('success', 'Le jeu a été modifié avec succès !');

        } catch (\Throwable $e){
            Log::debug($e);
            return redirect()->route('jeux.index')->withErrors(['La modification n\'a pas fonctionné']);
        }
    }
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try{
            $jeu = Jeu::findOrFail($id);
        
            $jeu->categories()->detach();
            $jeu->genres()->detach();
            $jeu->modes()->detach();
            $jeu->plateformes()->detach();
            $jeu->developpeurs()->detach();

            $jeu->commentaires()->delete();

            if ($jeu->media) {
                $jeu->media->delete();
            }

            if ($jeu->note) {
                $jeu->note->delete();
            }

            $jeu->types()->dissociate();  
            $jeu->groupe()->dissociate();
            $deleted = $jeu->delete();

            Log::info('Jeu supprimé ?', ['deleted' => $deleted]);

            return redirect()->route('jeux.index')->with('success', 'Le jeu et toutes ses données ont été supprimés.');
        } catch (\Throwable $e) {
            Log::error('Erreur lors de la suppression du jeu :', ['id' => $id, 'erreur' => $e->getMessage()]);
            return redirect()->route('jeux.index')->with('error', 'Impossible de supprimer le jeu.');
        }
    }

    public function telecharger($id) // va vers le site original du jeu
    {
        $jeu = Jeu::findOrFail($id);
        
        // Incrémenter
        $jeu->increment('download_count');
        
        return redirect($jeu->url_telechargement);
    }

    public function RegarderBA($id) // va vers le téléchargement
    {
        $jeu = Jeu::findOrFail($id);
        
        // Rediriger vers le lien de téléchargement
        return redirect($jeu->media->demoVideo);
    }

    public function administrer(){
        $nbJeux = Jeu::count();
        $nbUsagers = Usager::count();
        $nbProfs = Prof::count();
        $nbEtudiants = Etudiant::count();
        $nbGroupes = Groupe::count();
        $nbTelechargements = Jeu::sum('download_count');
        $moyenneSatisfaction = Commentaire::avg('satisfactionEtoile');
        $moyenneNoteSuperviseur = Note::avg('note');
        $jeuxNouvelAjoutes = Jeu::orderBy('created_at', 'desc')
                                ->limit(3)
                                ->get();
        $nouveauUtilisateurs = Usager::orderBy('created_at', 'desc')
                                ->limit(4)
                                ->get();
        return view('jeux.admin', compact('nbJeux', 'nbUsagers', 'nbProfs', 'nbEtudiants', 'nbGroupes', 'nbTelechargements', 'moyenneSatisfaction', 'moyenneNoteSuperviseur', 'jeuxNouvelAjoutes', 'nouveauUtilisateurs'));
    }

    public function aPropos(){
        return view ('jeux.aPropos');
    }

    public function communaute(){
        $profs = Prof::all();
        $developpeurs = Etudiant::all();
        return view ('jeux.communaute', compact('profs', 'developpeurs'));
    }
}

