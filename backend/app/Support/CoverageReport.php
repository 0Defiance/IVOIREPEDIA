<?php

namespace App\Support;

use App\Enums\ArticleType;
use App\Models\Article;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Couverture du référentiel éditorial (phase 1 de la feuille de route).
 *
 * Le référentiel `database/data/coverage-targets.php` déclare les articles
 * attendus. Ce rapport les rapproche des articles publiés, par slug et par
 * niveau d'infobox, puis compte les manques par domaine et par district.
 *
 * La commande `coverage:report` l'écrit ; le panneau et l'API le lisent.
 * `current()` retombe sur un calcul direct quand aucun fichier n'existe : la
 * carte affiche alors des chiffres réels sans attendre une commande.
 *
 * Une cible manquante n'est pas une erreur : c'est le travail qui reste.
 */
final class CoverageReport
{
    /** Rapport daté du dernier calcul (`storage/app/private/monitoring`). */
    public const PATH = 'monitoring/coverage.json';

    /** Libellés des domaines, dans l'ordre d'affichage. */
    private const DOMAINS = [
        'territory' => 'Territoires',
        'person' => 'Personnalités',
        'institution' => 'Institutions',
        'topic' => 'Sujets',
    ];

    /** @param  array<int, array<string, mixed>>  $targets */
    public function __construct(private readonly array $targets) {}

    /** Charge le référentiel ; un fichier absent donne un rapport vide. */
    public static function fromFile(?string $path = null): self
    {
        $path ??= database_path('data/coverage-targets.php');
        $targets = is_file($path) ? require $path : [];

        return new self(is_array($targets) ? $targets : []);
    }

    /**
     * Rapproche les cibles des articles publiés.
     *
     * Une seule requête : les slugs attendus, avec la catégorie pour les
     * personnes. Un article programmé ou en brouillon n'est pas publié, donc
     * il ne couvre rien.
     *
     * @return array<string, mixed>
     */
    public function build(): array
    {
        $targets = $this->normalize();
        $slugs = collect($targets)->pluck('key')->unique()->values()->all();

        $articles = $slugs === []
            ? collect()
            : Article::query()
                ->published()
                ->with('category:id,slug')
                ->whereIn('slug', $slugs)
                ->get(['id', 'slug', 'type', 'category_id', 'infobox']);

        $bySlug = $articles->groupBy('slug');
        $names = $this->districtNames($targets);

        $domains = [];
        $districts = [];
        $gaps = [];
        $coveredTotal = 0;

        foreach ($targets as $target) {
            $covered = $this->isCovered($target, $bySlug->get($target['key'], collect()));
            $coveredTotal += $covered ? 1 : 0;

            $domains[$target['kind']] ??= [
                'kind' => $target['kind'],
                'label' => self::DOMAINS[$target['kind']],
                'targets' => 0,
                'published' => 0,
                'missing' => 0,
                'percent' => 0.0,
            ];
            $domains[$target['kind']]['targets']++;
            $domains[$target['kind']][$covered ? 'published' : 'missing']++;

            $districtSlug = $target['district'];

            if ($districtSlug !== null) {
                $districts[$districtSlug] ??= [
                    'slug' => $districtSlug,
                    'name' => $names[$districtSlug] ?? Str::headline($districtSlug),
                    'targets' => 0,
                    'published' => 0,
                    'missing' => 0,
                    'percent' => 0.0,
                ];
                $districts[$districtSlug]['targets']++;
                $districts[$districtSlug][$covered ? 'published' : 'missing']++;
            }

            if (! $covered) {
                $gaps[] = [
                    'key' => $target['key'],
                    'label' => $target['label'],
                    'kind' => $target['kind'],
                    'level' => $target['level'],
                    'district' => $districtSlug,
                    'district_name' => $districtSlug === null
                        ? null
                        : ($names[$districtSlug] ?? Str::headline($districtSlug)),
                ];
            }
        }

        foreach ($domains as $kind => $domain) {
            $domains[$kind]['percent'] = self::percent($domain['published'], $domain['targets']);
        }

        foreach ($districts as $slug => $district) {
            $districts[$slug]['percent'] = self::percent($district['published'], $district['targets']);
        }

        // Le plus incomplet d'abord : c'est la liste des cinq districts que
        // le panneau met en avant.
        usort($districts, fn (array $a, array $b): int => $a['percent'] <=> $b['percent']
            ?: $b['missing'] <=> $a['missing']
            ?: strcmp($a['name'], $b['name']));

        // Par district, les districts avant leurs régions, puis par nom. Une
        // cible sans district (une personne, par exemple) passe à la fin.
        $rank = ['DISTRICT' => 0, 'REGION' => 1, 'CITY' => 2];
        $districtOf = fn (array $gap): string => $gap['district_name'] ?? '~';
        usort($gaps, fn (array $a, array $b): int => strcmp($districtOf($a), $districtOf($b))
            ?: ($rank[$a['level']] ?? 9) <=> ($rank[$b['level']] ?? 9)
            ?: strcmp($a['label'], $b['label']));

        return [
            'calculated_at' => now()->toIso8601String(),
            'calculated_on' => now()->toDateString(),
            'targets' => count($targets),
            'published' => $coveredTotal,
            'missing' => count($targets) - $coveredTotal,
            'percent' => self::percent($coveredTotal, count($targets)),
            'domains' => array_values($domains),
            'districts' => $districts,
            'gaps' => $gaps,
        ];
    }

    /** Dernier rapport écrit, ou null si la commande n'a jamais tourné. */
    public static function read(): ?array
    {
        $disk = Storage::disk('local');

        if (! $disk->exists(self::PATH)) {
            return null;
        }

        $raw = json_decode((string) $disk->get(self::PATH), true);

        if (! is_array($raw) || ! isset($raw['calculated_on'])) {
            return null;
        }

        return [
            'calculated_at' => isset($raw['calculated_at']) ? (string) $raw['calculated_at'] : null,
            'calculated_on' => (string) $raw['calculated_on'],
            'targets' => (int) ($raw['targets'] ?? 0),
            'published' => (int) ($raw['published'] ?? 0),
            'missing' => (int) ($raw['missing'] ?? 0),
            'percent' => (float) ($raw['percent'] ?? 0),
            'domains' => self::listOf($raw['domains'] ?? []),
            'districts' => self::listOf($raw['districts'] ?? []),
            'gaps' => self::listOf($raw['gaps'] ?? []),
        ];
    }

    /** @param  array<string, mixed>  $report */
    public static function store(array $report): void
    {
        Storage::disk('local')->put(
            self::PATH,
            (string) json_encode($report, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE),
        );
    }

    /** Rapport enregistré s'il existe, sinon calcul immédiat. */
    public function current(): array
    {
        return self::read() ?? $this->build();
    }

    /**
     * Nettoie le référentiel : une entrée sans slug ou sans domaine connu est
     * ignorée, pour qu'une faute de frappe ne casse pas le rapport.
     *
     * @return array<int, array{key: string, label: string, kind: string, level: string|null, category: string|null, district: string|null}>
     */
    private function normalize(): array
    {
        $targets = [];

        foreach ($this->targets as $target) {
            $key = trim((string) ($target['key'] ?? ''));
            $kind = (string) ($target['kind'] ?? '');

            if ($key === '' || ! array_key_exists($kind, self::DOMAINS)) {
                continue;
            }

            $targets[] = [
                'key' => $key,
                'label' => (string) ($target['label'] ?? Str::headline($key)),
                'kind' => $kind,
                'level' => isset($target['level']) ? strtoupper((string) $target['level']) : null,
                'category' => isset($target['category']) ? (string) $target['category'] : null,
                'district' => isset($target['district']) && $target['district'] !== ''
                    ? (string) $target['district']
                    : null,
            ];
        }

        return $targets;
    }

    /**
     * @param  array{key: string, label: string, kind: string, level: string|null, category: string|null, district: string|null}  $target
     * @param  Collection<int, Article>  $articles
     */
    private function isCovered(array $target, $articles): bool
    {
        foreach ($articles as $article) {
            if ($this->matches($target, $article)) {
                return true;
            }
        }

        return false;
    }

    /**
     * @param  array{key: string, label: string, kind: string, level: string|null, category: string|null, district: string|null}  $target
     */
    private function matches(array $target, Article $article): bool
    {
        return match ($target['kind']) {
            // Le bon slug ne suffit pas : le niveau d'infobox doit être
            // celui attendu, sinon un article sur une ville couvrirait à
            // tort la région du même nom.
            'territory' => $article->type === ArticleType::REGION
                && $target['level'] !== null
                && $target['level'] === $this->level($article),
            'person' => $article->type === ArticleType::BIOGRAPHY
                && ($target['category'] === null || $article->category->slug === $target['category']),
            'institution' => $article->type === ArticleType::INSTITUTION,
            'topic' => $article->type === ArticleType::TOPIC,
            default => false,
        };
    }

    private function level(Article $article): ?string
    {
        $level = data_get($article->infobox, 'level');

        return is_string($level) ? strtoupper($level) : null;
    }

    /**
     * Nom affiché de chaque district, lu sur les cibles de niveau DISTRICT.
     *
     * @param  array<int, array{key: string, label: string, kind: string, level: string|null, category: string|null, district: string|null}>  $targets
     * @return array<string, string>
     */
    private function districtNames(array $targets): array
    {
        $names = [];

        foreach ($targets as $target) {
            if ($target['level'] === 'DISTRICT' && $target['district'] !== null) {
                $names[$target['district']] = $target['label'];
            }
        }

        return $names;
    }

    private static function percent(int $covered, int $total): float
    {
        return $total === 0 ? 0.0 : round($covered / $total * 100, 1);
    }

    /**
     * @return array<int, array<string, mixed>>
     */
    private static function listOf(mixed $value): array
    {
        return array_values(array_filter((array) $value, 'is_array'));
    }
}
