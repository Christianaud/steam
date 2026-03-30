<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class JeuRequest extends FormRequest
{
    /**
     * Determine if the user is authorized to make this request.
     */
    public function authorize(): bool
    {
        return true;
    }

    /**
     * Get the validation rules that apply to the request.
     *
     * @return array<string, \Illuminate\Contracts\Validation\ValidationRule|array<mixed>|string>
     */
    public function rules(): array
    {
        return [
            'titre'=>'required|min:3|max:50',
            'description'=>'required|min:10|max:2000',
            'dateSortie'=>'required|Date|before_or_equal:today',
            'url_telechargement'=>'required|url|max:255',
            'type_id'=>'required|exists:types,id',
            'groupe_id'=>'required|exists:groupes,id',

            'categories_jeux' => 'required|array',
            'categories_jeux.*' => 'exists:categories,id',

            'genres_jeux' => 'required|array',
            'genres_jeux.*' => 'exists:genres,id',

            'modes_jeux' => 'required|array',
            'modes_jeux.*' => 'exists:modes,id',

            'plateformes_jeux' => 'required|array',
            'plateformes_jeux.*' => 'exists:plateformes,id',

            'jeux_etudiants' => 'nullable|array',
            'jeux_etudiants.*' => 'exists:etudiants,id',

            'note' => 'nullable|integer|min:0|max:100',
            'prof_id' => 'nullable|exists:profs,id',

            'imagePrincipal' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'image1' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'image2' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'image3' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'image4' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'image5' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'logoJeu' => 'nullable|image|mimes:jpeg,png,jpg,gif,webp,avif|max:2048',
            'demoVideo' => 'nullable|url|max:255',
        ];
    }

    public function messages(){
        return[
            //titre
            'titre.required'=>'Le titre est requis',
            'titre.min'=>'Le titre doit avoir plus de 3 caractères',
            'titre.max'=>'Le titre doit avoir plus de 50 caractères',
            'titre.string' => 'Le titre doit être une chaîne de texte valide.',

            //description
            'description.required' => 'La description est obligatoire.',
            'description.min' => 'La description doit contenir au moins 10 caractères.',
            'description.max' => 'La description ne peut pas dépasser 2000 caractères.',

            // Date
            'dateSortie.required' => 'La date de sortie est obligatoire.',
            'dateSortie.date' => 'La date de sortie doit être une date valide.',
            'dateSortie.before_or_equal' => 'La date de sortie ne peut pas être dans le futur.',

            // URL
            'url_telechargement.required' => 'URL de téléchargement est obligatoire.',
            'url_telechargement.url' => 'URL de téléchargement doit être valide (commencer par http ou https).',
            'url_telechargement.max' => 'URL de téléchargement ne peut pas dépasser 255 caractères.',

            // Type
            'type_id.required' => 'Le type de jeu est obligatoire.',
            'type_id.exists' => 'Le type sélectionné est invalide.',

            // Groupe
            'groupe_id.required'=>'Le groupe de jeu est obligatoire',
            'groupe_id.exists'=>'Le groupe de jeu n`existe meme pas',

            // Associations
            'categories_jeux.required' => 'Au moins une catégorie doit être sélectionnée.',
            'categories_jeux.array' => 'Les catégories doivent être un tableau.',
            'categories_jeux.*.exists' => 'Une des catégories sélectionnées est invalide.',

            'genres_jeux.required' => 'Au moins un genre doit être sélectionné.',
            'genres_jeux.array' => 'Les genres doivent être un tableau.',
            'genres_jeux.*.exists' => 'Un des genres sélectionnés est invalide.',

            'modes_jeux.required' => 'Au moins un mode doit être sélectionné.',
            'modes_jeux.array' => 'Les modes doivent être un tableau.',
            'modes_jeux.*.exists' => 'Un des modes sélectionnés est invalide.',

            'plateformes_jeux.required' => 'Au moins une plateforme doit être sélectionnée.',
            'plateformes_jeux.array' => 'Les plateformes doivent être un tableau.',
            'plateformes_jeux.*.exists' => 'Une des plateformes sélectionnées est invalide.',

            'jeux_etudiants.array' => 'Les étudiants doivent être un tableau.',
            'jeux_etudiants.*.exists' => 'Un des étudiants sélectionnés est invalide.',

            // Note
            'note.integer' => 'La note doit être un nombre entier.',
            'note.min' => 'La note doit être au moins 1.',
            'note.max' => 'La note ne peut pas dépasser 100.',

            'prof_id.exists' => 'Le professeur sélectionné est invalide.',

            // Médias
            'imagePrincipal.image' => 'L\'image principale doit être une image',
            'imagePrincipal.mimes' => 'L\'image principale doit être au format jpeg, png, jpg, gif, webp ou avif',
            'imagePrincipal.max' => 'L\'image principale ne peut pas dépasser 2 Mo',
            
            'image1.image' => 'L\'image 1 doit être une image',
            'image1.mimes' => 'L\'image 1 doit être au format jpeg, png, jpg, gif, webp ou avif',
            'image1.max' => 'L\'image 1 ne peut pas dépasser 2 Mo',

            'image2.image' => 'L\'image 2 doit être une image',
            'image2.mimes' => 'L\'image 2 doit être au format jpeg, png, jpg, gif, webp ou avif',
            'image2.max' => 'L\'image 2 ne peut pas dépasser 2 Mo',

            'image3.image' => 'L\'image 3 doit être une image',
            'image3.mimes' => 'L\'image 3 doit être au format jpeg, png, jpg, gif, webp ou avif',
            'image3.max' => 'L\'image 3 ne peut pas dépasser 2 Mo',

            'image4.image' => 'L\'image 4 doit être une image',
            'image4.mimes' => 'L\'image 4 doit être au format jpeg, png, jpg, gif, webp ou avif',
            'image4.max' => 'L\'image 4 ne peut pas dépasser 2 Mo',

            'image5.image' => 'L\'image 5 doit être une image',
            'image5.mimes' => 'L\'image 5 doit être au format jpeg, png, jpg, gif, webp ou avif',
            'image5.max' => 'L\'image 5 ne peut pas dépasser 2 Mo',

            'logoJeu.image' => 'Le logo doit être une image',
            'logoJeu.mimes' => 'Le logo doit être au format jpeg, png, jpg, gif, webp ou avif',
            'logoJeu.max' => 'Le logo ne peut pas dépasser 2 Mo',

            'demoVideo.url' => 'L\'URL de la vidéo doit être valide',
            'demoVideo.max' => 'L\'URL de la vidéo ne peut pas dépasser 255 caractères',
        ];
    }
}


