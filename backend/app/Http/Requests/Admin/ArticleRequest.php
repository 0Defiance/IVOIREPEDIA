<?php

namespace App\Http\Requests\Admin;

use App\Enums\ArticleType;
use App\Enums\ReferenceKind;
use App\Support\ArticleBody;
use App\Support\ReferenceUrl;
use Closure;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Validator;

/**
 * Création et modification d'un article depuis le panneau.
 *
 * Le corps est saisi au panneau comme du texte simple : chaque paragraphe
 * devient une opération Delta (`insert`), le format stocké ne change pas.
 * Une ligne commençant par « ## » devient un titre de section.
 */
class ArticleRequest extends FormRequest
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
            'type' => ['required', Rule::enum(ArticleType::class)],
            'category_id' => ['required', 'string', 'exists:categories,id'],
            'cover_image_url' => ['nullable', 'url', 'max:500'],
            'cover_image_alt' => ['nullable', 'string', 'max:255', 'required_with:cover_image_url'],
            'cover_image_credit' => ['nullable', 'string', 'max:255'],
            'cover_image_license' => ['nullable', 'string', 'max:60'],
            'cover_image_source_url' => [
                'nullable',
                'url',
                'max:500',
                $this->precisePageRule('L’adresse de la page source de l’image doit pointer vers une page précise, pas vers l’accueil d’un site.'),
            ],
            'references' => ['nullable', 'array', 'max:30'],
            'references.*.title' => ['nullable', 'string', 'max:255'],
            'references.*.authors' => ['nullable', 'string', 'max:255'],
            'references.*.publisher' => ['nullable', 'string', 'max:255'],
            'references.*.kind' => ['nullable', Rule::enum(ReferenceKind::class)],
            'references.*.year' => ['nullable', 'integer', 'min:1800', 'max:2100'],
            'references.*.published_on' => ['nullable', 'date_format:Y-m-d', 'before_or_equal:today'],
            'references.*.page' => ['nullable', 'string', 'max:20'],
            'references.*.archive_url' => ['nullable', 'url', 'max:500'],
            'references.*.excerpt' => ['nullable', 'string', 'max:300'],
            'references.*.url' => [
                'nullable',
                'url',
                'max:500',
                $this->precisePageRule('L’adresse de la source doit pointer vers une page précise, pas vers l’accueil d’un site.'),
            ],
            'infobox' => ['nullable', 'array', 'max:20'],
            'infobox.*.label' => ['nullable', 'string', 'max:60'],
            'infobox.*.value' => ['nullable', 'string', 'max:255'],
            'tags' => ['nullable', 'array', 'max:12'],
            'tags.*' => ['string', 'exists:tags,id'],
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
            'category_id.required' => 'Choisissez une catégorie.',
            'category_id.exists' => 'Cette catégorie n’existe pas.',
            'cover_image_url.url' => 'L’adresse de l’image n’est pas valide.',
            'cover_image_alt.required_with' => 'Un texte alternatif est obligatoire avec une image.',
            'cover_image_source_url.url' => 'L’adresse de la page source de l’image n’est pas valide.',
            'references.max' => 'Trente sources suffisent pour un article.',
            'references.*.url.url' => 'L’adresse de la source n’est pas valide.',
            'references.*.year.integer' => 'L’année de la source doit être un nombre.',
            'references.*.kind.enum' => 'Ce registre de source n’existe pas.',
            'references.*.published_on.date_format' => 'La date de parution s’écrit AAAA-MM-JJ.',
            'references.*.published_on.before_or_equal' => 'Une parution ne peut pas être datée dans le futur.',
            'references.*.archive_url.url' => 'L’adresse de l’archive n’est pas valide.',
            'references.*.excerpt.max' => 'Une citation de source ne dépasse pas 300 caractères.',
            'infobox.*.label.max' => 'Un libellé d’infobox ne dépasse pas 60 caractères.',
            'infobox.*.value.max' => 'Une valeur d’infobox ne dépasse pas 255 caractères.',
            'tags.max' => 'Douze étiquettes suffisent pour un article.',
            'tags.*.exists' => 'Cette étiquette n’existe pas.',
        ];
    }

    /**
     * Contenu Delta Quill construit à partir du texte saisi.
     *
     * @return array{ops: list<array<string, mixed>>}
     */
    public function content(): array
    {
        return ArticleBody::fromText((string) $this->input('body'));
    }

    /**
     * Un jalon de presse se cite au jour près et nomme son journal.
     *
     * La règle vit ici, ligne par ligne, parce qu'elle dépend de deux champs
     * de la même ligne : `required_if` ne sait pas regarder `publisher` quand
     * c'est `kind` qui décide. L'archive, elle, reste facultative — les sites
     * de presse ivoiriens n'en ont pas tous (séance 151).
     *
     * @return array<int, callable>
     */
    public function after(): array
    {
        return [function (Validator $validator): void {
            $rows = array_filter(
                (array) $this->input('references', []),
                fn (mixed $row): bool => is_array($row) && trim((string) ($row['title'] ?? '')) !== '',
            );

            $lastPress = null;

            foreach ($rows as $index => $row) {
                if (($row['kind'] ?? '') === ReferenceKind::PRESS->value) {
                    $lastPress = $index;

                    if (trim((string) ($row['publisher'] ?? '')) === '') {
                        $validator->errors()->add("references.$index.publisher", 'Un jalon de presse nomme son journal.');
                    }

                    if (trim((string) ($row['published_on'] ?? '')) === '') {
                        $validator->errors()->add("references.$index.published_on", 'Un jalon de presse porte sa date de parution exacte.');
                    }

                    continue;
                }

                // La page numérote les notes par `position` et sort la presse
                // dans une frise séparée : un jalon intercalé laisserait un
                // trou dans la liste (séance 178).
                if ($lastPress !== null) {
                    $validator->errors()->add(
                        "references.$lastPress.kind",
                        'Une source de presse ferme la liste : elle ne peut pas précéder une autre note.',
                    );

                    break;
                }
            }
        }];
    }

    /**
     * Sources saisies, dans l'ordre du formulaire — les lignes vides tombent.
     *
     * @return list<array{title: string, authors: string|null, publisher: string|null, kind: ReferenceKind, year: int|null, published_on: string|null, page: string|null, url: string|null, archive_url: string|null, excerpt: string|null}>
     */
    public function references(): array
    {
        $rows = $this->input('references');

        if (! is_array($rows)) {
            return [];
        }

        $references = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $title = trim((string) ($row['title'] ?? ''));

            if ($title === '') {
                continue;
            }

            $year = trim((string) ($row['year'] ?? ''));
            $publishedOn = $this->nullable($row['published_on'] ?? null);

            $references[] = [
                'title' => mb_substr($title, 0, 255),
                'authors' => $this->nullable($row['authors'] ?? null),
                'publisher' => $this->nullable($row['publisher'] ?? null),
                'kind' => ReferenceKind::tryFrom((string) ($row['kind'] ?? '')) ?? ReferenceKind::OTHER,
                // La date exacte porte l'année : la liste publique et la
                // bibliothèque gardent un tri lisible même quand seule
                // `published_on` a été saisie.
                'year' => $year !== ''
                    ? (int) $year
                    : ($publishedOn !== null ? (int) substr($publishedOn, 0, 4) : null),
                'published_on' => $publishedOn,
                'page' => $this->nullable($row['page'] ?? null),
                'url' => $this->nullable($row['url'] ?? null),
                'archive_url' => $this->nullable($row['archive_url'] ?? null),
                'excerpt' => $this->nullable($row['excerpt'] ?? null),
            ];
        }

        return $references;
    }

    /**
     * Infobox sous la forme stockée : libellé => valeur.
     *
     * @return array<string, string|list<string>>|null
     */
    public function infobox(): ?array
    {
        $rows = $this->input('infobox');

        if (! is_array($rows)) {
            return null;
        }

        $pairs = [];

        foreach ($rows as $row) {
            if (! is_array($row)) {
                continue;
            }

            $label = trim((string) ($row['label'] ?? ''));
            $value = trim((string) ($row['value'] ?? ''));

            // Une paire incomplète est ignorée : l'auteur peut laisser des
            // lignes vides sans que l'enregistrement échoue.
            if ($label === '' || $value === '') {
                continue;
            }

            $key = mb_substr($label, 0, 60);

            // Une valeur venue d'une liste (`nationalities`, `occupations`)
            // garde sa forme tant que le texte affiché n'a pas changé :
            // enregistrer une référence ne doit pas aplatir la fiche.
            $list = json_decode((string) ($row['list'] ?? ''), true);

            if (is_array($list) && $value === implode(', ', array_map('strval', $list))) {
                $pairs[$key] = $list;

                continue;
            }

            $pairs[$key] = mb_substr($value, 0, 255);
        }

        return $pairs === [] ? null : $pairs;
    }

    /**
     * Identifiants des étiquettes cochées.
     *
     * @return list<string>
     */
    public function tagIds(): array
    {
        /** @var array<int, string> $ids */
        $ids = array_values(array_filter((array) $this->input('tags', []), 'is_string'));

        return $ids;
    }

    /**
     * Refuse l'accueil d'un site là où une page précise est attendue.
     */
    private function precisePageRule(string $message): Closure
    {
        return function (string $attribute, mixed $value, Closure $fail) use ($message): void {
            if (is_string($value) && ReferenceUrl::isHomePage($value)) {
                $fail($message);
            }
        };
    }

    private function nullable(mixed $value): ?string
    {
        $text = trim((string) $value);

        return $text === '' ? null : $text;
    }
}
