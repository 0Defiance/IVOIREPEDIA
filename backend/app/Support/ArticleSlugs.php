<?php

namespace App\Support;

use App\Models\Article;
use Illuminate\Support\Str;

/**
 * Adresse lisible et unique d'un article.
 *
 * Partagé par le panneau et l'API : deux brouillons du même titre reçoivent
 * `titre`, `titre-2`, `titre-3`… et un article supprimé garde son adresse
 * réservée (`withTrashed`).
 */
final class ArticleSlugs
{
    public static function unique(string $title, ?string $ignoreId = null): string
    {
        $base = Str::slug($title) ?: 'article';
        $slug = $base;
        $suffix = 1;

        while (Article::withTrashed()
            ->where('slug', $slug)
            ->when($ignoreId !== null, fn ($query) => $query->whereKeyNot($ignoreId))
            ->exists()) {
            $slug = $base.'-'.(++$suffix);
        }

        return $slug;
    }
}
