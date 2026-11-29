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
