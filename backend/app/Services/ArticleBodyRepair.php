<?php

namespace App\Services;

use App\Models\Article;
use App\Support\ArticleBody;

/**
 * Restaure les blocs du corps d'un article fusionné par l'ancien formulaire
 * (séance 164), à partir d'un contenu de référence issu des seeders.
 *
 * La comparaison porte sur le texte, pas sur la structure : le contenu actuel
 * a perdu ses séparations, pas ses mots. Si le texte normalisé diffère de la
 * référence, une retouche rédactionnelle a eu lieu : on ne recopie rien.
 */
final class ArticleBodyRepair
{
    /** Statuts rendus par `repair()`. */
    public const RESTORED = 'restauré';

    public const PLANNED = 'à restaurer';

    public const INTACT = 'déjà en blocs';

    public const DIVERGENT = 'texte divergent';

    public const NO_REFERENCE = 'sans référence';

    /**
     * @param  array{ops?: list<array<string, mixed>>}  $expected
     */
    public function repair(Article $article, array $expected, bool $dry = false): string
    {
        $ops = $article->content['ops'] ?? [];

        if (is_array($ops) && count($ops) > 1) {
            return self::INTACT;
        }

        $expectedOps = $expected['ops'] ?? [];

        if ($expectedOps === []) {
            return self::NO_REFERENCE;
        }

        if (self::normalize($article->plainText()) !== self::normalize(ArticleBody::toText($expected))) {
            return self::DIVERGENT;
        }

        if ($dry) {
            return self::PLANNED;
        }

        $article->forceFill(['content' => ['ops' => $expectedOps]])->saveQuietly();

        return self::RESTORED;
    }

    /** Texte comparable : sans marqueurs de titre, espaces normalisés. */
    public static function normalize(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', str_replace('## ', '', $text)));
    }
}
