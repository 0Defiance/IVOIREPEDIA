<?php

namespace App\Services;

use App\Models\Article;

/**
 * Découpe un paragraphe trop long en plusieurs blocs, aux frontières de
 * phrases déjà présentes (séance 167).
 *
 * La reconstruction a parfois laissé des paragraphes de plus de 1 000
 * caractères. Le service n'ajoute que des coupures : le texte concaténé,
 * espaces normalisés, doit rester identique, sinon rien n'est écrit. Un
 * paragraphe sans frontière de phrase exploitable reste intact.
 */
final class ArticleParagraphSplitter
{
    public const SPLIT = 'découpé';

    public const PLANNED = 'à découper';

    public const INTACT = 'aucun paragraphe long';

    public const UNSPLITTABLE = 'paragraphe insécable';

    public const FAILED = 'texte non conservé';

    /** Longueur à partir de laquelle un paragraphe est examiné. */
    private const DEFAULT_MIN_CHARS = 700;

    /** On coupe après une phrase dès que le bloc courant atteint cette taille. */
    private const MIN_CHUNK_CHARS = 400;

    /** Un découpage qui laisserait un bloc plus long que ce seuil est refusé. */
    private const MAX_CHUNK_CHARS = 900;

    /**
     * @return array{status: string, blocks_before: int, blocks_after: int, long: int, split: int}
     */
    public function split(Article $article, bool $dry = false, int $minChars = self::DEFAULT_MIN_CHARS): array
    {
        $ops = $article->content['ops'] ?? [];
        $ops = is_array($ops) ? $ops : [];
        $before = count($ops);
        $result = [];
        $long = 0;
        $split = 0;

        foreach ($ops as $op) {
            if (! is_array($op) || ! isset($op['insert']) || ! is_string($op['insert'])) {
                $result[] = $op;

                continue;
            }

            $attributes = $op['attributes'] ?? null;

            // Titres, listes, citations et texte stylé gardent leur bloc : une
            // coupure ferait perdre l'attribut du second morceau.
            if (is_array($attributes) && $attributes !== []) {
                $result[] = $op;

                continue;
            }

            $text = rtrim($op['insert'], "\n");

            if ($text === '' || mb_strlen($text) <= $minChars) {
                $result[] = $op;

                continue;
            }

            $long++;
            $chunks = $this->chunks($text);

            if (count($chunks) <= 1) {
                $result[] = $op;

                continue;
            }

            $split++;

            foreach ($chunks as $chunk) {
                $result[] = ['insert' => $chunk."\n"];
            }
        }

        $projected = count($result);
        $textBefore = self::normalize($article->plainText());
        $textAfter = self::normalize($this->plainText($result));

        if ($textBefore !== $textAfter) {
            return [
                'status' => self::FAILED,
                'blocks_before' => $before,
                'blocks_after' => $before,
                'long' => $long,
                'split' => 0,
            ];
        }

        if ($split === 0) {
            return [
                'status' => $long > 0 ? self::UNSPLITTABLE : self::INTACT,
                'blocks_before' => $before,
                'blocks_after' => $before,
                'long' => $long,
                'split' => 0,
            ];
        }

        if ($dry) {
            return [
                'status' => self::PLANNED,
                'blocks_before' => $before,
                'blocks_after' => $projected,
                'long' => $long,
                'split' => $split,
            ];
        }

        $article->forceFill(['content' => ['ops' => $result]])->saveQuietly();

        return [
            'status' => self::SPLIT,
            'blocks_before' => $before,
            'blocks_after' => $projected,
            'long' => $long,
            'split' => $split,
        ];
    }

    /**
     * Découpe aux fins de phrase, en visant des blocs d'au moins 400
     * caractères. Un seul découpage possible mais un bloc encore trop long
     * (une phrase interminable) annule tout.
     *
     * @return list<string>
     */
    private function chunks(string $text): array
    {
        $sentences = preg_split(
            '/(?<=[.!?…])\s+(?=[A-ZÀÂÄÇÉÈÊËÎÏÔÖÙÛÜŸ])/u',
            $text,
            -1,
            PREG_SPLIT_NO_EMPTY,
        );

        if (! is_array($sentences) || count($sentences) < 2) {
            return [$text];
        }

        $chunks = [];
        $current = '';

        foreach ($sentences as $sentence) {
            $sentence = trim($sentence);

            if ($sentence === '') {
                continue;
            }

            if ($current !== '' && mb_strlen($current) >= self::MIN_CHUNK_CHARS) {
                $chunks[] = $current;
                $current = $sentence;

                continue;
            }

            $current = $current === '' ? $sentence : $current.' '.$sentence;
        }

        if ($current !== '') {
            $chunks[] = $current;
        }

        foreach ($chunks as $chunk) {
            if (mb_strlen($chunk) > self::MAX_CHUNK_CHARS) {
                return [$text];
            }
        }

        return count($chunks) > 1 ? $chunks : [$text];
    }

    /** @param list<array<string, mixed>> $ops */
    private function plainText(array $ops): string
    {
        $text = '';

        foreach ($ops as $op) {
            if (isset($op['insert']) && is_string($op['insert'])) {
                $text .= $op['insert'];
            }
        }

        return trim($text);
    }

    /** Texte comparable : seuls les espaces ajoutés par les coupures changent. */
    public static function normalize(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }
}
