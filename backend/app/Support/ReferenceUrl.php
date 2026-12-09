<?php

namespace App\Support;

/**
 * Une référence de bibliographie doit pointer vers une page précise : l'accueil
 * d'un site (sans chemin, ou seulement « / ») ne porte aucune information
 * vérifiable. Une racine de langue (« /fr », « /en-us ») est l'accueil du site
 * dans cette langue, pas un document : elle est refusée aussi (séance 217).
 * Une URL à requête, comme assnat.ci/?page, reste une page réelle.
 */
final class ReferenceUrl
{
    public static function isHomePage(string $url): bool
    {
        $parts = parse_url($url);

        if ($parts === false || ! isset($parts['host'])) {
            return false;
        }

        if (isset($parts['query'])) {
            return false;
        }

        $segments = array_values(array_filter(
            explode('/', $parts['path'] ?? ''),
            fn (string $segment): bool => $segment !== '',
        ));

        if ($segments === []) {
            return true;
        }

        return count($segments) === 1 && self::isLocale($segments[0]);
    }

    /** Codes de langue acceptés comme racine d'un site. */
    private const LANGUAGES = [
        'ar', 'de', 'en', 'es', 'fr', 'it', 'nl', 'pt', 'ru', 'sw', 'zh',
    ];

    /**
     * Une racine de langue : un code de la liste, région de deux lettres
     * facultative (`/fr`, `/en-us`). Une page courte comme `/faq` reste une
     * page, qu'aucun code de langue ne désigne.
     */
    private static function isLocale(string $segment): bool
    {
        $parts = preg_split('#[-_]#', strtolower($segment));

        if ($parts === false || $parts === [] || count($parts) > 2) {
            return false;
        }

        if (! in_array($parts[0], self::LANGUAGES, true)) {
            return false;
        }

        return count($parts) === 1
            || (strlen($parts[1]) === 2 && ctype_alpha($parts[1]));
    }
}
