<?php

namespace App\Services;

use App\Models\Article;

/**
 * Reconstruit les blocs d'un corps fusionné à partir de son texte publié.
 *
 * Les seeders donnent la charpente (titres de section et débuts de
 * paragraphes) ; quand le texte a été réécrit au point qu'aucun titre ne
 * correspond, les titres sont repérés dans le texte lui-même. Dans les deux
 * cas, seules des coupures sont ajoutées : le texte final, espaces normalisés,
 * doit être identique au texte publié, sinon rien n'est écrit (séance 166).
 */
final class ArticleBodyRebuild
{
    public const REBUILT = 'reconstruit';

    public const PLANNED = 'à reconstruire';

    public const INTACT = 'déjà en blocs';

    public const NO_HEADINGS = 'sans titres repérables';

    public const FAILED = 'texte non conservé';

    private const HEADER = 2;

    /** Déterminants acceptés en tête d'un titre repéré dans le texte. */
    private const DETERMINERS = '(?:Le|La|Les|Un|Une|Des|Du|N[\'’]|L[\'’])';

    /** Mots qui ne peuvent pas terminer un titre de section. */
    private const STOP_WORDS = [
        'le', 'la', 'les', 'un', 'une', 'des', 'du', 'de', 'd', 'l', 'et', 'ou',
        'à', 'au', 'aux', 'en', 'dans', 'pour', 'par', 'sur', 'avec', 'ce',
        'cette', 'ces', 'son', 'sa', 'ses', 'leur', 'leurs', 'il', 'elle',
        'ils', 'elles', 'on', 'nous', 'vous', 'je', 'tu', 'qui', 'que', 'dont',
        'où', 'comme', 'mais', 'donc', 'or', 'ni', 'car', 'si', 'quand',
        'lorsque', 'après', 'avant', 'entre', 'chez', 'sans', 'sous', 'vers',
        'depuis', 'pendant', 'afin', 'ainsi', 'alors', 'puis', 'enfin',
        'toutefois', 'cependant', 'huit', 'neuf', 'dix', 'deux', 'trois',
        'quatre', 'cinq', 'six', 'sept', 'cent', 'mille',
    ];

    /**
     * @param  array{ops?: list<array<string, mixed>>}  $reference
     * @return array{status: string, blocks: int, headings: int, mode: string}
     */
    public function rebuild(Article $article, array $reference, bool $dry = false): array
    {
        $ops = $article->content['ops'] ?? [];
        $existing = is_array($ops) ? count($ops) : 0;

        if ($existing > 1) {
            return $this->result(self::INTACT, $existing, 0, 'aucun');
        }

        $text = self::normalizeSpace($article->plainText());
        $sections = $this->referenceSections($reference);

        $headings = $this->locateHeadings($text, $sections);
        $mode = 'seeders';

        if ($headings === []) {
            $headings = $this->guessHeadings($text);
            $mode = 'heuristique';
        }

        if ($headings === []) {
            return $this->result(self::NO_HEADINGS, $existing, 0, $mode);
        }

        $rebuilt = $this->compose($text, $headings, $sections);
        $blocks = $rebuilt['ops'];

        if (! $this->preservesText($text, $blocks)) {
            return $this->result(self::FAILED, $existing, $rebuilt['headings'], $mode);
        }

        if ($dry) {
            return $this->result(self::PLANNED, count($blocks), $rebuilt['headings'], $mode);
        }

        $article->forceFill(['content' => ['ops' => $blocks]])->saveQuietly();

        return $this->result(self::REBUILT, count($blocks), $rebuilt['headings'], $mode);
    }

    /** Texte comparable : espaces normalisés, marqueurs de titre retirés. */
    public static function normalize(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', str_replace('## ', '', $text)));
    }

    private static function normalizeSpace(string $text): string
    {
        return trim((string) preg_replace('/\s+/u', ' ', $text));
    }

    /**
     * Titres et paragraphes de référence, section par section.
     *
     * L'index 0 est le chapeau (avant le premier titre) ; les suivants portent
     * les paragraphes de chaque titre, dans l'ordre du seeder.
     *
     * @param  array{ops?: list<array<string, mixed>>}  $reference
     * @return list<array{title: string|null, paragraphs: list<string>}>
     */
    private function referenceSections(array $reference): array
    {
        $sections = [['title' => null, 'paragraphs' => []]];

        foreach ($reference['ops'] ?? [] as $op) {
            if (! isset($op['insert']) || ! is_string($op['insert'])) {
                continue;
            }

            $text = self::normalizeSpace($op['insert']);

            if ($text === '') {
                continue;
            }

            if (($op['attributes']['header'] ?? null) === self::HEADER) {
                $sections[] = ['title' => $text, 'paragraphs' => []];

                continue;
            }

            $sections[array_key_last($sections)]['paragraphs'][] = $text;
        }

        return $sections;
    }

    /**
     * Repère les titres de référence dans le texte publié, dans l'ordre.
     *
     * @param  list<array{title: string|null, paragraphs: list<string>}>  $sections
     * @return list<array{pos: int, title: string, section: int}>
     */
    private function locateHeadings(string $text, array $sections): array
    {
        $found = [];
        $cursor = 0;

        foreach ($sections as $index => $section) {
            $title = $section['title'];

            if ($title === null) {
                continue;
            }

            if (preg_match($this->titlePattern($title), $text, $match, PREG_OFFSET_CAPTURE, $cursor) !== 1) {
                continue;
            }

            $found[] = ['pos' => $match[1][1], 'title' => $match[1][0], 'section' => $index];
            $cursor = $match[1][1] + strlen($match[1][0]);
        }

        return $found;
    }

    /**
     * Titres repérés directement dans le texte : une phrase qui commence par
     * un déterminant, sans ponctuation forte ni chiffre, et que suit une
     * phrase commençant par une majuscule.
     *
     * @return list<array{pos: int, title: string, section: int}>
     */
    private function guessHeadings(string $text): array
    {
        $pattern = '/(?<=^|[.!?…])\s*((?:'.self::DETERMINERS.'[\p{L}\p{M}\p{N}\'’\-]*)'
            .'(?:[ ,]+[\p{Ll}\p{M}\p{N}\'’\-]+){0,7})\s+(\p{Lu}[\p{L}\p{M}\-’\']*)/u';

        preg_match_all($pattern, $text, $matches, PREG_OFFSET_CAPTURE | PREG_SET_ORDER);

        $found = [];

        foreach ($matches as $match) {
            $title = trim($match[1][0]);
            $length = mb_strlen($title);

            if ($length < 3 || $length > 70) {
                continue;
            }

            if (preg_match('/[.!?;:0-9«»]/u', $title) === 1) {
                continue;
            }

            $words = preg_split('/\s+/u', mb_strtolower($title)) ?: [];

            if ($words === [] || in_array(end($words), self::STOP_WORDS, true)) {
                continue;
            }

            $after = $match[2][1] + strlen($match[2][0]);

            if (mb_substr($text, $after, 1) === ',') {
                continue;
            }

            $found[] = ['pos' => $match[1][1], 'title' => $title, 'section' => -1];
        }

        return $found;
    }

    /**
     * Découpe le texte aux titres, puis chaque section aux débuts de
     * paragraphes connus des seeders. Les phrases ajoutées depuis restent
     * attachées au paragraphe précédent.
     *
     * @param  list<array{pos: int, title: string, section: int}>  $headings
     * @param  list<array{title: string|null, paragraphs: list<string>}>  $sections
     * @return array{ops: list<array<string, mixed>>, headings: int}
     */
    private function compose(string $text, array $headings, array $sections): array
    {
        $ops = [];
        $first = $headings[0]['pos'];
        $preamble = trim(substr($text, 0, $first));

        if ($preamble !== '') {
            $ops[] = $this->paragraph($preamble);
        }

        foreach ($headings as $i => $heading) {
            $ops[] = $this->header($heading['title']);
            $start = $heading['pos'] + strlen($heading['title']);
            $end = $headings[$i + 1]['pos'] ?? strlen($text);
            $body = trim(substr($text, $start, $end - $start));

            if ($body === '') {
                continue;
            }

            $paragraphs = $heading['section'] >= 0
                ? ($sections[$heading['section']]['paragraphs'] ?? [])
                : [];

            foreach ($this->splitParagraphs($body, $paragraphs) as $chunk) {
                $ops[] = $this->paragraph($chunk);
            }
        }

        return ['ops' => $ops, 'headings' => count($headings)];
    }

    /**
     * @param  list<string>  $referenceParagraphs
     * @return list<string>
     */
    private function splitParagraphs(string $body, array $referenceParagraphs): array
    {
        $anchors = [];

        foreach ($referenceParagraphs as $paragraph) {
            $sentence = $this->sentences($paragraph)[0] ?? $paragraph;
            $anchor = mb_substr(self::normalizeSpace($sentence), 0, 45);

            if (mb_strlen($anchor) >= 20) {
                $anchors[] = $anchor;
            }
        }

        $sentences = $this->sentences($body);

        if ($anchors === [] || count($sentences) < 2) {
            return [self::normalizeSpace($body)];
        }

        $chunks = [];
        $buffer = [];
        $next = 0;

        foreach ($sentences as $index => $sentence) {
            $normalized = self::normalizeSpace($sentence);

            if ($next < count($anchors) && str_starts_with($normalized, $anchors[$next])) {
                if ($index > 0 && $buffer !== []) {
                    $chunks[] = implode(' ', $buffer);
                    $buffer = [];
                }

                $next++;
            }

            $buffer[] = $sentence;
        }

        $chunks[] = implode(' ', $buffer);

        return $chunks;
    }

    /** @return list<string> */
    private function sentences(string $text): array
    {
        return preg_split('/(?<=[.!?…])\s+(?=[\p{Lu}\p{Ps}\p{Pi}\p{Nd}])/u', $text, -1, PREG_SPLIT_NO_EMPTY) ?: [];
    }

    private function titlePattern(string $title): string
    {
        $quoted = preg_quote($title, '/');
        $quoted = str_replace("'", "['’‘]", $quoted);
        $quoted = str_replace('\\-', '[\\s\\-]*', $quoted);
        $quoted = str_replace('\\ ', '[\\s\\-]+', $quoted);

        return '/(?:^|[.!?…»])\s*('.$quoted.')(?=\s|$)/iu';
    }

    /** @return array<string, mixed> */
    private function paragraph(string $text): array
    {
        return ['insert' => self::normalizeSpace($text)."\n"];
    }

    /** @return array<string, mixed> */
    private function header(string $text): array
    {
        return ['insert' => self::normalizeSpace($text)."\n", 'attributes' => ['header' => self::HEADER]];
    }

    /**
     * @param  list<array<string, mixed>>  $ops
     */
    private function preservesText(string $text, array $ops): bool
    {
        $rebuilt = '';

        foreach ($ops as $op) {
            $rebuilt .= (($op['attributes']['header'] ?? null) === self::HEADER ? '## ' : '').($op['insert'] ?? '')."\n\n";
        }

        return self::normalize($rebuilt) === $text;
    }

    /** @return array{status: string, blocks: int, headings: int, mode: string} */
    private function result(string $status, int $blocks, int $headings, string $mode): array
    {
        return ['status' => $status, 'blocks' => $blocks, 'headings' => $headings, 'mode' => $mode];
    }
}
