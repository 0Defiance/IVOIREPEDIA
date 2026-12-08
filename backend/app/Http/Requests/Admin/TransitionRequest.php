<?php

namespace App\Http\Requests\Admin;

use App\Services\Workflow;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

/** Action de workflow demandée depuis le panneau. */
class TransitionRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, mixed>
     */
    public function rules(): array
    {
        return [
            'action' => ['required', 'string', Rule::in(array_keys(Workflow::RULES))],
            'comment' => ['nullable', 'string', 'max:1000'],
            // Version sur laquelle la fiche était ouverte : comparée par le
            // contrôleur, comme à l'enregistrement. Facultative pour les pages
            // ouvertes avant le déploiement (séance 182).
            'lock_version' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'action.required' => 'Aucune action demandée.',
            'action.in' => 'Cette action n’existe pas.',
            'comment.max' => 'Le commentaire ne peut pas dépasser 1 000 caractères.',
            'lock_version.integer' => 'La version de l’article est invalide.',
            'lock_version.min' => 'La version de l’article est invalide.',
        ];
    }
}
