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

    /** Une racine de langue : deux ou trois lettres, avec région facultative. */
    private static function isLocale(string $segment): bool
    {
        return preg_match('/^[a-z]{2,3}([-_][a-z]{2,4})?$/i', $segment) === 1;
    }
}
