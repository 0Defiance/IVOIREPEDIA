<?php

namespace App\Http\Requests\Api;

use App\Support\ArticleBody;
use Illuminate\Foundation\Http\FormRequest;

/**
 * Brouillon écrit depuis l'application Flutter (Sprint 2).
 *
 * Mêmes bornes que le formulaire du panneau (`Admin\ArticleRequest`) : le
 * serveur reste la référence, l'application n'anticipe que pour l'ergonomie.
 * `lock_version` est facultatif à la création, obligatoire pour signaler un
 * conflit d'édition.
 */
class DraftRequest extends FormRequest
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
            'title' => ['required', 'string', 'min:3', 'max:255'],
            'summary' => ['required', 'string', 'min:10', 'max:500'],
            'body' => ['required', 'string', 'min:20', 'max:60000'],
            'category' => ['required', 'string', 'exists:categories,slug'],
            'lock_version' => ['nullable', 'integer', 'min:0'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function messages(): array
    {
        return [
            'title.required' => 'Donnez un titre à l’article.',
            'title.min' => 'Le titre doit contenir au moins 3 caractères.',
            'summary.required' => 'Écrivez un résumé : il sert de chapô et de description.',
            'summary.min' => 'Le résumé doit contenir au moins 10 caractères.',
            'summary.max' => 'Le résumé ne peut pas dépasser 500 caractères.',
            'body.required' => 'Le corps de l’article est vide.',
            'body.min' => 'Le corps de l’article est trop court.',
            'category.required' => 'Choisissez une catégorie.',
            'category.exists' => 'Cette catégorie n’existe pas.',
            'lock_version.integer' => 'La version de l’article est invalide.',
        ];
    }

    /**
     * @return array{ops: list<array<string, mixed>>}
     */
    public function content(): array
    {
        return ArticleBody::fromText((string) $this->input('body'));
    }
}
