<?php

namespace App\Enums;

/**
 * Registre d'une source d'article — CONTEXT §8.2.
 *
 * Une référence n'est pas une « source » indifférenciée : son registre décide
 * de la section où elle apparaît sur la page article. La presse a la sienne,
 * chronologique, parce qu'elle raconte la trajectoire d'un sujet ; les
 * documents officiels restent dans les notes numérotées et les ouvrages dans
 * la bibliographie.
 */
enum ReferenceKind: string
{
    case PRESS = 'PRESS';
    case BOOK = 'BOOK';
    case REPORT = 'REPORT';
    case DATA = 'DATA';
    case OFFICIAL = 'OFFICIAL';
    case ARCHIVE = 'ARCHIVE';
    case WEB = 'WEB';
    case OTHER = 'OTHER';

    /** Libellé affiché dans le panneau (français). */
    public function label(): string
    {
        return match ($this) {
            self::PRESS => 'Presse',
            self::BOOK => 'Ouvrage',
            self::REPORT => 'Rapport ou document',
            self::DATA => 'Jeu de données',
            self::OFFICIAL => 'Source institutionnelle',
            self::ARCHIVE => 'Archive',
            self::WEB => 'Page web',
            self::OTHER => 'Autre',
        };
    }

    /** Un jalon de presse : daté, signé par un journal, jamais anonyme. */
    public function isPress(): bool
    {
        return $this === self::PRESS;
    }

    /**
     * Libellés proposés dans le formulaire, du plus éditorial au plus vague.
     *
     * @return array<string, string>
     */
    public static function labels(): array
    {
        $labels = [];

        foreach (self::cases() as $case) {
            $labels[$case->value] = $case->label();
        }

        return $labels;
    }
}
