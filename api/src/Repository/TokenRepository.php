<?php

// Path: api/src/Repository/TokenRepository.php

declare(strict_types=1);

namespace App\Repository;

use App\Core\Auth\TokenTypes;
use App\Core\Exceptions\Client\Auth\InvalidTokenException;

final class TokenRepository extends Repository
{
    private function makeTokenKey(TokenTypes $type, string $token): string
    {
        return "token:{$type->value}:{$token}";
    }

    public function saveToken(
        TokenTypes $type,
        string $token,
        mixed $value,
        ?int $expiration
    ): bool {
        if ($expiration !== null) {
            return $this->redis->setex(
                $this->makeTokenKey($type, $token),
                $expiration,
                $value
            );
        }

        return $this->redis->set($this->makeTokenKey($type, $token), $value);
    }

    public function fetchTokenValue(TokenTypes $type, string $token): mixed
    {
        $value = $this->redis->get($this->makeTokenKey($type, $token));

        if ($value === false) {
            throw new InvalidTokenException();
        }

        return $value;
    }

    public function deleteToken(TokenTypes $type, string $token): void
    {
        $this->redis->del($this->makeTokenKey($type, $token));
    }
}
