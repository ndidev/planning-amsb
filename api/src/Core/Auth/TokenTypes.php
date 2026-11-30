<?php

// Path: api/src/Core/Auth/TokenTypes.php

declare(strict_types=1);

namespace App\Core\Auth;

enum TokenTypes: string
{
    case PASSWORD_INITIALIZATION = 'password_initialization';
}
