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
                $blocks[] = ($isHeader ? '## ' : '').$text;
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

            if (str_starts_with($block, '## ')) {
                $ops[] = [
                    'insert' => mb_substr(ltrim(substr($block, 3)), 0, 200)."\n",
                    'attributes' => ['header' => 2],
                ];

                continue;
            }

            $ops[] = ['insert' => str_replace("\n", ' ', $block)."\n"];
        }

        return ['ops' => $ops];
    }
}
