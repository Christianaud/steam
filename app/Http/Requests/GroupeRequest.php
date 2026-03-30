<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class GroupeRequest extends FormRequest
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
     */
    public function rules(): array
    {
        // Pour l'update, on doit ignorer l'ID courant pour les uniques
        $groupeId = $this->route('groupe')->id ?? null;

        return [
            'code' => [
                'required',
                'string',
                'max:20',
                Rule::unique('groupes', 'code')->ignore($groupeId),
            ],
            'nom' => [
                'required',
                'string',
                'max:255',
            ],
            'session' => [
                'required',
                'string',
                'max:50',
            ],
            'prof_id' => [
                'nullable',
                'exists:profs,id',
            ],
        ];
    }

    /**
     * Messages personnalisés
     */
    public function messages(): array
    {
        return [
            'code.required' => 'Le code du groupe est requis.',
            'code.string'   => 'Le code doit être une chaîne de caractères.',
            'code.max'      => 'Le code ne peut pas dépasser 20 caractères.',
            'code.unique'   => 'Ce code est déjà utilisé.',

            'nom.required' => 'Le nom du groupe est requis.',
            'nom.string'   => 'Le nom doit être une chaîne de caractères.',
            'nom.max'      => 'Le nom ne peut pas dépasser 255 caractères.',

            'session.required' => 'La session est requise.',
            'session.string'   => 'La session doit être une chaîne de caractères.',
            'session.max'      => 'La session ne peut pas dépasser 50 caractères.',

            'prof_id.exists' => 'Le professeur sélectionné est invalide.',
        ];
    }
}
