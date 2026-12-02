<?php

namespace App\Models;

use App\Enums\ArticleStatus;
use App\Enums\ArticleType;
use App\Enums\ReferenceKind;
use App\Support\ArticleBody;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\SoftDeletes;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Cache;

/**
 * Article encyclopédique — CONTEXT §8.2/§8.3.
 *
 * `content` et `infobox` sont du JSON : Delta Quill, jamais de HTML (ADR-003),
 * ce qui évite toute injection de balises côté lecture publique.
 *
 * @property string $id
 * @property string $title
 * @property string $slug
 * @property string $summary
 * @property array<string, mixed> $content
 * @property array<string, mixed>|null $infobox
 * @property ArticleType $type
 * @property ArticleStatus $status
 * @property string|null $series
 * @property array<string, string>|null $series_state
 * @property string|null $cover_image_url
 * @property int|null $cover_image_width
 * @property string|null $cover_image_alt
 * @property string|null $cover_image_credit
 * @property string|null $cover_image_license
 * @property string|null $cover_image_source_url
 * @property Carbon|null $published_at
 * @property Carbon|null $updated_at
 * @property-read Category $category
 * @property-read User $author
 * @property-read Collection<int, Tag> $tags
 * @property-read Collection<int, ArticleReference> $references
 * @property-read Collection<int, ArticleVersion> $versions
 * @property-read Collection<int, EditorialAction> $actions
 */
#[Fillable([
    'title', 'slug', 'summary', 'content', 'infobox', 'type', 'series', 'series_state', 'status',
    'cover_image_url', 'cover_image_width', 'cover_image_alt', 'cover_image_credit',
    'cover_image_license', 'cover_image_source_url',
    'lock_version', 'current_version',
    'author_id', 'category_id', 'published_at',
])]
class Article extends Model
{
    use HasFactory, HasUuids, SoftDeletes;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'content' => 'array',
            'infobox' => 'array',
            'series_state' => 'array',
            'type' => ArticleType::class,
            'status' => ArticleStatus::class,
            'published_at' => 'datetime',
            'cover_image_width' => 'integer',
            'lock_version' => 'integer',
            'current_version' => 'integer',
        ];
    }

    /** Clé de version de la liste publique (voir `cacheGeneration`). */
    private const CACHE_GENERATION_KEY = 'articles.cache.generation';

    /**
     * Version de la liste publique : chaque écriture d'article l'incrémente.
     * Les réponses mises en cache portent ce numéro, ce qui les périme d'un
     * coup sans avoir à énumérer toutes les combinaisons de filtres.
     */
    public static function cacheGeneration(): int
    {
        return (int) Cache::get(self::CACHE_GENERATION_KEY, 0);
    }

    protected static function booted(): void
    {
        static::saved(static fn () => self::bumpCacheGeneration());
        static::deleted(static fn () => self::bumpCacheGeneration());
    }

    private static function bumpCacheGeneration(): void
    {
        Cache::forever(self::CACHE_GENERATION_KEY, self::cacheGeneration() + 1);
    }

    /**
     * Univers de la lecture publique : publié ET daté (un article programmé
     * n'apparaît pas avant son heure). Cf. CONTEXT §11.1.
     *
     * @param  Builder<Article>  $query
     */
    public function scopePublished(Builder $query): void
    {
        $query->where('status', ArticleStatus::PUBLISHED)
            ->whereNotNull('published_at')
            ->where('published_at', '<=', now());
    }

    /** @param  Builder<Article>  $query */
    public function scopeInCategory(Builder $query, string $slug): void
    {
        $query->whereHas('category', fn (Builder $q) => $q->where('slug', $slug));
    }

    /** @param  Builder<Article>  $query */
    public function scopeTaggedWith(Builder $query, string $slug): void
    {
        $query->whereHas('tags', fn (Builder $q) => $q->where('slug', $slug));
    }

    /** Recherche simple : titre, résumé, et nom de catégorie (RCH-01). */
    public function scopeMatching(Builder $query, string $term): void
    {
        $like = '%'.str_replace(['%', '_'], ['\%', '\_'], $term).'%';

        $query->where(function (Builder $q) use ($like): void {
            $q->where('title', 'like', $like)
                ->orWhere('summary', 'like', $like);
        });
    }

    /** @return BelongsTo<User, $this> */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }

    /** @return BelongsTo<Category, $this> */
    public function category(): BelongsTo
    {
        return $this->belongsTo(Category::class);
    }

    /** @return BelongsToMany<Tag, $this> */
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(Tag::class, 'article_tag');
    }

    /** @return HasMany<ArticleReference, $this> */
    public function references(): HasMany
    {
        return $this->hasMany(ArticleReference::class)->orderBy('position');
    }

    /**
     * Jalons de presse, du plus ancien au plus récent : la trajectoire du
     * sujet, lue dans l'ordre du temps (séance 151).
     *
     * @return HasMany<ArticleReference, $this>
     */
    public function pressReferences(): HasMany
    {
        return $this->hasMany(ArticleReference::class)
            ->where('kind', ReferenceKind::PRESS->value)
            ->orderBy('published_on')
            ->orderBy('year')
            ->orderBy('position');
    }

    /**
     * Jalons enregistrés (ADR-005), du plus ancien au plus récent.
     *
     * @return HasMany<ArticleVersion, $this>
     */
    public function versions(): HasMany
    {
        return $this->hasMany(ArticleVersion::class)->orderBy('number');
    }

    /**
     * Journal éditorial de cet article, du plus récent au plus ancien.
     *
     * @return HasMany<EditorialAction, $this>
     */
    public function actions(): HasMany
    {
        return $this->hasMany(EditorialAction::class)->latest('created_at');
    }

    /**
     * Paliers servis par Wikimedia Commons pour les vignettes.
     * Une largeur arbitraire répond 400 (vérifié le 22 novembre 2026).
     */
    public const COVER_WIDTHS = [250, 500, 960, 1280];

    /**
     * URL de la vignette à servir : la plus grande variante qui ne dépasse
     * pas le fichier d'origine. Quand l'original est déjà petit (zaouli,
     * 681 px), c'est la variante 500 px — jamais un agrandissement.
     * Retourne null quand la largeur d'origine est inconnue : l'appelant
     * garde alors l'URL d'origine.
     */
    public function coverImageThumbUrl(): ?string
    {
        $url = $this->cover_image_url;

        if ($url === null || $url === '' || $this->cover_image_width === null) {
            return null;
        }

        $best = null;

        // La couverture s’affiche en 960 px : on sert le plus grand palier
        // qui ne dépasse ni la demande ni le fichier d’origine.
        $limit = min(960, $this->cover_image_width);

        foreach (self::COVER_WIDTHS as $width) {
            if ($width <= $limit) {
                $best = $width;
            }
        }

        if ($best === null) {
            return $url;
        }

        if (preg_match('#/(\d+)px-([^/]+)$#', $url, $match) === 1) {
            $current = (int) $match[1];

            return $current <= $best
                ? $url
                : substr($url, 0, -strlen($match[0])).'/'.$best.'px-'.$match[2];
        }

        // URL d'origine : on insère `/thumb` et on suffixe la largeur.
        $origin = [];

        if (preg_match('#^(https?://[^/]+/wikipedia/)commons/([^/]+/[^/]+)/([^/]+)$#', $url, $origin) !== 1) {
            return $url;
        }

        $parts = parse_url($url);

        return sprintf(
            '%s://%s/wikipedia/commons/thumb/%s/%s/%dpx-%s',
            $parts['scheme'] ?? 'https',
            'thumb.wikimedia.org',
            $origin[2],
            $origin[3],
            $best,
            $origin[3],
        );
    }

    /**
     * Texte du formulaire d'édition : blocs séparés par une ligne vide, titres
     * préfixés de « ## », pour que l'enregistrement ne les fusionne pas.
     */
    public function editableBody(): string
    {
        return ArticleBody::toText($this->content);
    }

    /** Texte brut du contenu : aperçu dans le panneau, jamais publié tel quel. */
    public function plainText(): string
    {
        $text = '';
        $ops = $this->content['ops'] ?? [];

        if (is_array($ops)) {
            foreach ($ops as $op) {
                if (is_array($op) && isset($op['insert']) && is_string($op['insert'])) {
                    $text .= $op['insert'];
                }
            }
        }

        return trim($text);
    }

    /** Temps de lecture estimé (≈ 200 mots/minute), pour l'interface. */
    public function readingMinutes(): int
    {
        $text = '';
        $ops = $this->content['ops'] ?? [];

        if (is_array($ops)) {
            foreach ($ops as $op) {
                if (is_array($op) && isset($op['insert']) && is_string($op['insert'])) {
                    $text .= ' '.$op['insert'];
                }
            }
        }

        $words = max(1, str_word_count($text));

        return max(1, (int) ceil($words / 200));
    }
}
