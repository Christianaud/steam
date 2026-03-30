<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class EtudiantRequest extends FormRequest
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
            'groupe_id' => 'required|exists:groupes,id',
            'nom' => 'required|string|min:2|max:50',
            'prenom' => 'required|string|min:2|max:50',
        ];
    }

    public function messages(): array
    {
        return [
            'groupe_id.required' => 'La sélection d\'un groupe est obligatoire.',
            'groupe_id.exists' => 'Le groupe sélectionné est invalide.',
            
            'nom.required' => 'Le nom est obligatoire.',
            'nom.min' => 'Le nom doit avoir au moins 2 caractères.',
            'nom.max' => 'Le nom ne peut pas dépasser 50 caractères.',
            
            'prenom.required' => 'Le prénom est obligatoire.',
            'prenom.min' => 'Le prénom doit avoir au moins 2 caractères.',
            'prenom.max' => 'Le prénom ne peut pas dépasser 50 caractères.',
        ];
    }
}
