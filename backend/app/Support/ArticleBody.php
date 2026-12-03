<?php

namespace App\Support;

/**
 * Texte saisi → Delta Quill (ADR-003).
 *
 * Le panneau et l'API d'écriture produisent le même format : un paragraphe par
 * bloc, une ligne « ## … » devenant un titre de section. Le contenu stocké ne
 * contient donc jamais de HTML, quel que soit le client qui écrit.
 */
final class ArticleBody
{
    /**
     * Contenu stocké → texte du formulaire, blocs séparés par une ligne vide.
     *
     * `plainText()` colle les blocs avec un seul saut de ligne : réinjecté
     * dans `fromText()`, qui ne coupe que sur une ligne vide, il fusionnait
     * tout le corps en un paragraphe (séance 164). Ici, chaque bloc reprend
     * sa forme saisissable : « ## » pour un titre, paragraphe sinon.
     */
    public static function toText(mixed $content): string
    {
        $ops = is_array($content) ? ($content['ops'] ?? []) : [];
        $blocks = [];

        if (is_array($ops)) {
            foreach ($ops as $op) {
                if (! is_array($op) || ! isset($op['insert']) || ! is_string($op['insert'])) {
                    continue;
                }

                $text = trim($op['insert']);

                if ($text === '') {
                    continue;
                }

                $isHeader = ($op['attributes']['header'] ?? null) === 2;

                if (! $isHeader) {
                    $blocks[] = $text;

                    continue;
                }

                // Un titre peut avoir gardé le paragraphe qui le suit dans la
                // même opération (fiches écrites avant la séance 175) : le
                // formulaire les présente en deux blocs.
                [$title, $rest] = array_pad(preg_split('/\R/u', $text, 2) ?: [], 2, '');
                $blocks[] = '## '.trim((string) $title);

                $rest = trim((string) $rest);

                if ($rest !== '') {
                    $blocks[] = trim(preg_replace('/\R/u', ' ', $rest) ?? $rest);
                }
            }
        }

        return implode("\n\n", $blocks);
    }

    /**
     * @return array{ops: list<array<string, mixed>>}
     */
    public static function fromText(string $text): array
    {
        $ops = [];

        foreach (preg_split('/\R{2,}/u', $text) ?: [] as $block) {
            $block = trim($block);

            if ($block === '') {
                continue;
            }

            $lines = preg_split('/\R/u', $block) ?: [];

            // Un titre saisi avec son paragraphe sur la ligne suivante reste
            // deux blocs : le titre n'avale plus le texte qui le suit, et
            // rien n'est coupé (la limite de 200 caractères de la séance 175
            // retirait la fin du titre et du paragraphe).
            if (str_starts_with($lines[0], '## ')) {
                $title = trim(ltrim(substr($lines[0], 3)));

                if ($title !== '') {
                    $ops[] = [
                        'insert' => $title."\n",
                        'attributes' => ['header' => 2],
                    ];
                }

                $rest = trim(implode(' ', array_map('trim', array_slice($lines, 1))));

                if ($rest !== '') {
                    $ops[] = ['insert' => $rest."\n"];
                }

                continue;
            }

            $ops[] = ['insert' => (preg_replace('/\R/u', ' ', $block) ?? $block)."\n"];
        }

        return ['ops' => $ops];
    }
}
