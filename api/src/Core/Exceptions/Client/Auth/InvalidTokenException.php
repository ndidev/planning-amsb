<?php

// Path: api/src/Core/Exceptions/Client/Auth/InvalidTokenException.php

declare(strict_types=1);

namespace App\Core\Exceptions\Client\Auth;

/**
 * Exception lancée lorsque le token n'est pas valide.
 */
class InvalidTokenException extends UnauthorizedException
{
    private const DEFAULT_MESSAGE = "Le token n'existe pas ou n'est plus actif";

    public function __construct(string $message = self::DEFAULT_MESSAGE)
    {
        parent::__construct($message);
    }
}
