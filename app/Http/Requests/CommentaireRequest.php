<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class CommentaireRequest extends FormRequest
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
            'contenu' => 'required|string|min:3|max:1000',
            'satisfactionEtoile' => 'required|integer|min:1|max:5',
            'usager_id' => 'required|exists:usagers,id',
            'jeu_id' => 'required|exists:jeux,id',
        ];
    }

    public function messages()
    {
        return [
            'contenu.required' => 'Le contenu du commentaire est obligatoire.',
            'contenu.string' => 'Le contenu doit être un texte valide.',
            'contenu.min' => 'Le commentaire doit contenir au moins :min caractères.',
            'contenu.max' => 'Le commentaire ne peut pas dépasser :max caractères.',

            'satisfactionEtoile.required' => 'La note est obligatoire.',
            'satisfactionEtoile.integer' => 'La note doit être un nombre entier.',
            'satisfactionEtoile.min' => 'La note minimale est 1 étoile.',
            'satisfactionEtoile.max' => 'La note maximale est 5 étoiles.',

            'usager_id.required' => 'Le commentaire doit être associé à un usager.',
            'usager_id.exists' => 'L’usager sélectionné n’existe pas.',

            'jeu_id.required' => 'Le commentaire doit être associé à un jeu.',
            'jeu_id.exists' => 'Le jeu sélectionné n’existe pas.',
        ];
    }
}
