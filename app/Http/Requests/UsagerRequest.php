<?php

namespace App\Http\Requests;
use Illuminate\Validation\Rule;

use Illuminate\Foundation\Http\FormRequest;

class UsagerRequest extends FormRequest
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

            'login' => ['required','string','max:50','unique:usagers,login'],
            'email' => ['required','email','unique:usagers,email'],
            'password' => ['required','string','min:6'],
            'role' => ['required', Rule::in(['admin','etudiant','visiteur'])],
            'avatar' => ['nullable', 'image', 'max:2048'],
            //
        ];
    }

    public function messages(): array
    {
        return [
            // LOGIN
            'login.required' => 'Le login est requis.',
            'login.string'   => 'Le login doit être une chaîne de caractères.',
            'login.max'      => 'Le login ne peut pas dépasser 50 caractères.',
            'login.unique'   => 'Ce login est déjà utilisé.',

            // EMAIL
            'email.required' => 'L\'email est requis.',
            'email.email'    => 'Veuillez entrer un email valide.',
            'email.unique'   => 'Cet email est déjà utilisé.',

            // PASSWORD
            'password.required'  => 'Le mot de passe est requis.',
            'password.string'    => 'Le mot de passe doit être une chaîne de caractères.',
            'password.min'       => 'Le mot de passe doit contenir au moins 6 caractères.',

            // ROLE
            'role.required' => 'Le rôle est requis.',
            'role.in'       => 'Le rôle sélectionné est invalide.',

            // AVATAR
            'avatar.image'  => 'Le fichier doit être une image.',
            'avatar.max'    => 'L’image ne doit pas dépasser 2 Mo.',
        ];
    }
}
