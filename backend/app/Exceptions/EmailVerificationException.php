<?php

namespace App\Exceptions;

use RuntimeException;

/**
 * Lien de vérification inutilisable : jeton inconnu, déjà utilisé ou expiré.
 *
 * Comme pour la réinitialisation, le message est le même dans les trois cas :
 * un visiteur n'a pas à savoir lequel s'applique.
 */
class EmailVerificationException extends RuntimeException
{
    public function __construct()
    {
        parent::__construct(
            'Ce lien de vérification n’est plus valable. Demandez-en un nouveau depuis votre compte.',
        );
    }
}
