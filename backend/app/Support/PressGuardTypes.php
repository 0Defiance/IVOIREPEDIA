<?php

namespace App\Support;

use App\Enums\ArticleType;
use App\Exceptions\WorkflowException;

/**
 * Valeurs admises dans `press.guard_types` (séance 161).
 *
 * Une faute de frappe (`BIOGRAPHIE`, `INSTITUTIONS`, une espace de trop) ne
 * doit pas retirer un type de la garde en silence : toute valeur inconnue
 * refuse la publication avec un message qui donne la liste admise. La
 * configuration reste ainsi fail-closed, même avant l'ouverture de la
 * campagne.
 */
final class PressGuardTypes
{
    /** @return list<string> */
    public static function known(): array
    {
        return array_map(
            fn (ArticleType $type): string => $type->value,
            ArticleType::cases(),
        );
    }

    /**
     * @param  array<array-key, mixed>  $types
     *
     * @throws WorkflowException
     */
    public static function assertValid(array $types): void
    {
        $known = self::known();

        $unknown = array_values(array_unique(array_diff(
            array_map('strval', $types),
            $known,
        )));

        if ($unknown !== []) {
            throw new WorkflowException(
                'PRESS_GUARD_CONFIG',
                sprintf(
                    'press.guard_types contient un type inconnu (%s). Valeurs admises : %s.',
                    implode(', ', $unknown),
                    implode(', ', $known),
                ),
            );
        }
    }
}
