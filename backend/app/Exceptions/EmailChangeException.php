<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Changement d'adresse refusé ou lien inutilisable.
 *
 * Le message vient du service : mot de passe faux, adresse déjà prise, lien
 * inconnu, déjà servi ou expiré.
 */
class EmailChangeException extends RuntimeException
{
    public function __construct(string $message = 'Ce lien de changement d’adresse n’est plus valable. Demandez-en un nouveau.')
    {
        parent::__construct($message);
    }
}
