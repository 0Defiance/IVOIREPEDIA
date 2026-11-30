<?php

namespace App\Http\Resources;

use App\Models\Article;
use Illuminate\Http\Request;

/**
 * Article complet pour la page de lecture : contenu Delta Quill, infobox,
 * références numérotées et étiquettes.
 *
 * @mixin Article
 */
class ArticleResource extends ArticleSummaryResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            ...parent::toArray($request),
            'content' => $this->content,
            'infobox' => $this->infobox,
            'updated_at' => $this->updated_at?->toIso8601String(),
            'tags' => $this->whenLoaded('tags', fn () => $this->tags
                ->map(fn ($tag) => ['name' => $tag->name, 'slug' => $tag->slug])
                ->values()),
            'references' => $this->whenLoaded('references', fn () => $this->references
                ->map(fn ($reference) => [
                    'position' => $reference->position,
                    'source_id' => $reference->sourceKeyValue(),
                    'kind' => $reference->kind->value,
                    'authors' => $reference->authors,
                    'title' => $reference->title,
                    'publisher' => $reference->publisher,
                    'year' => $reference->year,
                    'published_on' => $reference->published_on?->toDateString(),
                    'page' => $reference->page,
                    'url' => $reference->url,
                    'archive_url' => $reference->archive_url,
                    'excerpt' => $reference->excerpt,
                    'accessed_at' => $reference->accessed_at?->toDateString(),
                    'note' => $reference->note,
                ])
                ->values()),
            // Le parcours de presse, à part et déjà trié dans l'ordre du temps :
            // `references` garde l'ordre des appels `[n]` du corps, que la
            // page ne doit pas réordonner.
            'press' => $this->whenLoaded('references', fn () => $this->references
                ->filter(fn ($reference) => $reference->kind->isPress())
                ->sortBy([
                    // Comparaison sur la date ISO : un jalon sans date passe en
                    // tête au lieu de faire échouer le tri.
                    fn ($a, $b) => strcmp((string) $a->published_on, (string) $b->published_on),
                    fn ($a, $b) => $a->position <=> $b->position,
                ])
                ->map(fn ($reference) => [
                    'position' => $reference->position,
                    'source_id' => $reference->sourceKeyValue(),
                    'title' => $reference->title,
                    'publisher' => $reference->publisher,
                    'year' => $reference->year,
                    'published_on' => $reference->published_on?->toDateString(),
                    'page' => $reference->page,
                    'url' => $reference->url,
                    'archive_url' => $reference->archive_url,
                    'excerpt' => $reference->excerpt,
                ])
                ->values()),
        ];
    }
}
