<?php

namespace Database\Seeders;

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Models\Article;
use App\Models\Category;
use App\Models\Tag;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

/**
 * Couverture territoriale : les douze districts et les trente régions de
 * Côte d'Ivoire qui n'avaient pas encore de fiche publiée (séance 253).
 *
 * Les données viennent de `database/data/territories.php` : effectifs et
 * ménages du RGPH 2021, situation et limites de la notice Wikipédia, et
 * monographie régionale de l'ANStat quand elle est publiée. Chaque fiche
 * cite le recensement, le décret n° 2011-263 et sa notice Wikipédia.
 *
 * Le seeder suit la même règle de protection que la série des villes : un
 * article publié qui n'appartient pas à la série `territoires` n'est jamais
 * réécrit, et une fiche de la série n'est mise à jour que si son empreinte
 * montre qu'elle n'a pas été modifiée à la main depuis le passage précédent.
 * Les références et l'étiquette de niveau s'ajoutent sans retrait.
 *
 * Les illustrations de couverture ne sont pas gérées ici : elles viennent de
 * `articles:attach-images`.
 */
class TerritoryArticleSeeder extends Seeder
{
    public const SERIES = 'territoires';

    /** Document officiel des résultats du RGPH 2021, source des effectifs. */
    public const CENSUS_URL = 'https://plan.gouv.ci/uploads/publications/RGPH2021-RESULTATS-GLOBAUX-VF.pdf';

    private const CENSUS_REFERENCE = [
        'kind' => 'REPORT',
        'authors' => 'ANStat (ex-INS)',
        'title' => 'Recensement général de la population et de l’habitat (RGPH) 2021 — résultats globaux définitifs',
        'publisher' => 'Ministère de l’Économie, du Plan et du Développement',
        'year' => 2022,
        'url' => self::CENSUS_URL,
    ];

    private const DECREE_REFERENCE = [
        'kind' => 'OFFICIAL',
        'authors' => 'République de Côte d’Ivoire',
        'title' => 'Décret n° 2011-263 du 28 septembre 2011 portant organisation du territoire national en districts et en régions',
        'publisher' => 'Journal officiel de la République de Côte d’Ivoire',
        'year' => 2011,
        'url' => null,
    ];

    /** Champs produits par la série et protégés par empreinte. */
    private const SYNCED_FIELDS = ['title', 'summary', 'content', 'infobox'];

    public function run(): void
    {
        /** @var array<string, array<string, mixed>> $territories */
        $territories = require database_path('data/territories.php');
        /** @var array{regions: array<string, array{title: string, url: string}>, cities: array<string, string>} $monographs */
        $monographs = require database_path('data/cities-monographs.php');

        $author = $this->author();
        $category = Category::query()->firstOrCreate(
            ['slug' => 'geographie'],
            ['name' => 'Géographie', 'position' => 1],
        );
        $tags = [
            'DISTRICT' => Tag::query()->updateOrCreate(['slug' => 'district'], ['name' => 'District']),
            'REGION' => Tag::query()->updateOrCreate(['slug' => 'region'], ['name' => 'Région']),
        ];

        $created = 0;
        $updated = 0;
        $preserved = 0;
        $untouched = 0;
        /** @var array<int, string> $divergents */
        $divergents = [];

        $index = 0;

        foreach ($territories as $slug => $territory) {
            $slug = (string) $slug;
            $blocks = $this->blocks($territory);
            $article = Article::withTrashed()->where('slug', $slug)->first();

            if ($article !== null && $article->series !== self::SERIES) {
                $untouched++;

                continue;
            }

            $attributes = [
                'title' => $territory['name'],
                'summary' => $territory['summary'],
                'content' => $this->delta($blocks),
                'infobox' => [
                    'level' => $territory['level'],
                    'population' => $territory['population'],
                    'populationYear' => 2021,
                ],
            ];

            if ($article === null) {
                $article = Article::query()->create([
                    ...$attributes,
                    'slug' => $slug,
                    'series' => self::SERIES,
                    'series_state' => $this->fingerprints($attributes),
                    'type' => ArticleType::REGION,
                    'status' => ArticleStatus::PUBLISHED,
                    'lock_version' => 1,
                    'current_version' => 1,
                    'author_id' => $author->id,
                    'category_id' => $category->id,
                    'published_at' => now()->subDays($index * 2 + 1),
                ]);
                $created++;
            } else {
                /** @var array<string, string> $state */
                $state = is_array($article->series_state) ? $article->series_state : [];
                /** @var array<int, string> $divergent */
                $divergent = [];
                $writable = $this->writableFields($article, $attributes, $state, $divergent);

                if (count($writable) < count(self::SYNCED_FIELDS)) {
                    $preserved++;
                }

                if ($divergent !== []) {
                    $divergents[] = $slug;
                }

                $article->fill([
                    ...$writable,
                    'series' => self::SERIES,
                    'series_state' => $state,
                ])->save();

                $updated++;
            }

            $article->tags()->syncWithoutDetaching([$tags[$territory['level']]->id]);

            $this->attachReference($article, self::CENSUS_REFERENCE);
            $this->attachReference($article, self::DECREE_REFERENCE);
            $this->attachReference($article, [
                'kind' => 'WEB',
                'authors' => null,
                'title' => $territory['wikipedia']['title'].' — Wikipédia',
                'publisher' => 'Wikimedia Foundation',
                'year' => null,
                'url' => $territory['wikipedia']['url'],
            ]);

            $monograph = $monographs['regions'][$territory['monograph'] ?? ''] ?? null;

            if ($monograph !== null && isset($territory['monograph'])) {
                $this->attachReference($article, [
                    'kind' => 'REPORT',
                    'authors' => 'ANStat (ex-INS)',
                    'title' => $monograph['title'],
                    'publisher' => 'ANStat',
                    'year' => null,
                    'url' => $monograph['url'],
                ]);
            }

            $index++;
        }

        $this->command?->info(sprintf(
            '%d fiche(s) créée(s), %d mise(s) à jour (dont %d avec des champs édités préservés), %d article(s) hors série laissé(s) intact(s).',
            $created,
            $updated,
            $preserved,
            $untouched,
        ));

        if ($divergents !== []) {
            $this->command?->warn(sprintf(
                'Contenu différent de la série, conservé et désormais protégé : %s. Pour reprendre la version de la série, videz `series_state` de ces fiches.',
                implode(', ', $divergents),
            ));
        }
    }

    /**
     * Assemble les blocs de la fiche : texte de `territories.php`, puis la
     * section Démographie écrite à partir des seuls effectifs du RGPH 2021.
     *
     * @param  array<string, mixed>  $territory
     * @return array<int, array{0: string, 1: string}>
     */
    private function blocks(array $territory): array
    {
        $blocks = $territory['blocks'];
        $district = $territory['level'] === 'DISTRICT';
        $population = $this->number((int) $territory['population']);
        $men = $this->number((int) $territory['men']);
        $women = $this->number((int) $territory['women']);
        $households = $this->number((int) $territory['households']);
        $average = number_format((float) $territory['averageSize'], 1, ',', ' ');

        $blocks[] = ['h2', 'Démographie'];
        $blocks[] = ['p', sprintf(
            'Au recensement général de la population et de l’habitat de 2021 (RGPH 2021, ANStat), %s comptait %s habitants : %s hommes et %s femmes. Les %s ménages recensés comptaient en moyenne %s personnes.',
            $district ? 'le district' : 'la région',
            $population,
            $men,
            $women,
            $households,
            $average,
        )];

        return $blocks;
    }

    private function number(int $value): string
    {
        return number_format($value, 0, ',', ' ');
    }

    /**
     * Ajoute une référence si la même adresse (ou, à défaut, le même titre)
     * n'est pas déjà portée par l'article.
     *
     * @param  array<string, mixed>  $reference
     */
    private function attachReference(Article $article, array $reference): void
    {
        $query = $article->references();

        if (($reference['url'] ?? null) !== null) {
            $query->where('url', $reference['url']);
        } else {
            $query->where('title', $reference['title'])->whereNull('url');
        }

        if ($query->exists()) {
            return;
        }

        $article->references()->create([
            ...$reference,
            'position' => ((int) $article->references()->max('position')) + 1,
            'accessed_at' => now()->toDateString(),
        ]);
    }

    /**
     * Ne garde que les champs que le seeder peut encore écrire : ceux dont
     * l'empreinte enregistrée correspond toujours au contenu de la base.
     *
     * @param  array<string, mixed>  $attributes
     * @param  array<string, string>  $state
     * @param  array<int, string>  $divergent
     * @return array<string, mixed>
     */
    private function writableFields(Article $article, array $attributes, array &$state, array &$divergent): array
    {
        $writable = [];

        foreach (self::SYNCED_FIELDS as $field) {
            $fingerprint = $this->fingerprint($attributes[$field]);
            $recorded = $state[$field] ?? null;
            $current = $this->fingerprint($article->getAttribute($field));

            if ($recorded !== null) {
                if ($recorded !== $current) {
                    continue;
                }

                $writable[$field] = $attributes[$field];
                $state[$field] = $fingerprint;

                continue;
            }

            $state[$field] = $fingerprint;

            if ($current === $fingerprint) {
                $writable[$field] = $attributes[$field];

                continue;
            }

            $divergent[] = $field;
        }

        return $writable;
    }

    /**
     * @param  array<string, mixed>  $attributes
     * @return array<string, string>
     */
    private function fingerprints(array $attributes): array
    {
        $prints = [];

        foreach (self::SYNCED_FIELDS as $field) {
            $prints[$field] = $this->fingerprint($attributes[$field] ?? null);
        }

        return $prints;
    }

    private function fingerprint(mixed $value): string
    {
        $json = json_encode($this->canonical($value), JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);

        return hash('sha256', (string) $json);
    }

    /**
     * Trie les clés avant d'empreindre : MySQL réordonne les objets JSON, et
     * l'empreinte d'une valeur relue doit rester celle de la valeur écrite.
     */
    private function canonical(mixed $value): mixed
    {
        if (! is_array($value)) {
            return $value;
        }

        if (! array_is_list($value)) {
            ksort($value);
        }

        return array_map(fn (mixed $item): mixed => $this->canonical($item), $value);
    }

    /**
     * Convertit les blocs simples en Delta Quill (ADR-003 : jamais de HTML).
     *
     * @param  array<int, array{0: string, 1: string}>  $blocks
     * @return array{ops: array<int, array<string, mixed>>}
     */
    private function delta(array $blocks): array
    {
        $ops = [];

        foreach ($blocks as [$kind, $text]) {
            $ops[] = match ($kind) {
                'h2' => ['insert' => $text."\n", 'attributes' => ['header' => 2]],
                'li' => ['insert' => $text."\n", 'attributes' => ['list' => 'bullet']],
                'quote' => ['insert' => $text."\n", 'attributes' => ['blockquote' => true]],
                default => ['insert' => $text."\n"],
            };
        }

        return ['ops' => $ops];
    }

    /** Le premier compte éditorial existant, sinon le compte de rédaction. */
    private function author(): User
    {
        $author = User::query()
            ->whereIn('role', ['ADMIN', 'EDITOR'])
            ->orderBy('created_at')
            ->first();

        return $author ?? User::query()->firstOrCreate(
            ['email' => 'redaction@ivoirepedia.ci'],
            [
                'name' => 'La rédaction',
                'password_hash' => Hash::make(Str::random(40)),
                'role' => 'EDITOR',
                'email_verified_at' => now(),
            ],
        );
    }
}
