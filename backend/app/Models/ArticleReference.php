<?php

namespace App\Models;

use App\Enums\ReferenceKind;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

/**
 * Référence bibliographique d'un article — CONTEXT §8.2.
 * La table s'appelle `article_references` (`references` est réservé en MySQL)
 * et l'ordre d'affichage est porté par `position`.
 *
 * Un jalon de presse (`kind = PRESS`) porte en plus sa date de parution
 * exacte, sa page et, si elle existe, une copie archivée. L'archive n'est
 * jamais exigée : les sites de presse ivoiriens n'en ont pas tous (séance
 * 151), et une source vérifiable sans archive vaut mieux qu'une source
 * écartée.
 *
 * @property string $id
 * @property string $article_id
 * @property int $position
 * @property ReferenceKind $kind
 * @property string|null $authors
 * @property string $title
 * @property string|null $publisher
 * @property int|null $year
 * @property Carbon|null $published_on
 * @property string|null $page
 * @property string|null $url
 * @property string|null $archive_url
 * @property string|null $excerpt
 * @property Carbon|null $accessed_at
 * @property string|null $note
 */
#[Fillable([
    'article_id', 'position', 'kind', 'authors', 'title', 'publisher',
    'year', 'published_on', 'page', 'url', 'archive_url', 'excerpt',
    'accessed_at', 'note',
])]
class ArticleReference extends Model
{
    use HasUuids;

    protected $table = 'article_references';

    /** La table ne porte pas de colonnes de dates (CONTEXT §8.2). */
    public $timestamps = false;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'position' => 'integer',
            'kind' => ReferenceKind::class,
            'year' => 'integer',
            'published_on' => 'date',
            'accessed_at' => 'date',
        ];
    }

    /**
     * Jalons de presse, du plus ancien au plus récent : la page article les
     * lit comme un parcours, pas comme une bibliographie.
     *
     * @param  Builder<ArticleReference>  $query
     */
    public function scopePress(Builder $query): void
    {
        $query->where('kind', ReferenceKind::PRESS->value)
            ->orderBy('published_on')
            ->orderBy('year')
            ->orderBy('position');
    }

    /**
     * Identifiant public et stable de la référence, identique dans la fiche
     * article et dans la bibliothèque des sources : c'est lui qui relie un
     * appel `[n]` à la bonne fiche.
     */
    public static function sourceKey(?string $publisher, string $title, ?string $url): string
    {
        return substr(sha1(($publisher ?? '').'|'.$title.'|'.($url ?? '')), 0, 12);
    }

    public function sourceKeyValue(): string
    {
        return self::sourceKey($this->publisher, $this->title, $this->url);
    }

    /** @return BelongsTo<Article, $this> */
    public function article(): BelongsTo
    {
        return $this->belongsTo(Article::class);
    }
}
