<?php

// Path: api/src/Service/TokenService.php

declare(strict_types=1);

namespace App\Service;

use App\Core\Array\Environment;
use App\Core\Auth\AccountStatus;
use App\Core\Auth\TokenTypes;
use App\Core\Exceptions\Client\Auth\InvalidTokenException;
use App\Repository\TokenRepository;
use App\Service\UserService;

final class TokenService
{
    private TokenRepository $tokenRepository;

    public function __construct()
    {
        $this->tokenRepository = new TokenRepository();
    }

    /**
     * Crée un token d'initialisation de mot de passe pour l'utilisateur spécifié.
     * 
     * @param string $uid 
     * 
     * @return string 
     */
    public function createPasswordInitializationToken(string $uid): string
    {
        $token = $this->makeToken();

        $expiration = Environment::getInt("PASSWORD_INITIALIZATION_TOKEN_EXPIRATION", 3600);

        $this->tokenRepository->saveToken(
            TokenTypes::PASSWORD_INITIALIZATION,
            $token,
            $uid,
            $expiration
        );

        return $token;
    }

    /**
     * Récupère les informations d'un token d'initialisation de mot de passe.
     * 
     * @param string $token Le token d'initialisation de mot de passe présent dans l'URL.
     * 
     * @return string Le login associé au token.
     */
    public function getLoginFromPasswordInitializationUrlToken(string $token): string
    {
        $uid = $this->tokenRepository->fetchTokenValue(TokenTypes::PASSWORD_INITIALIZATION, $token);

        if (!\is_string($uid)) {
            throw new InvalidTokenException();
        }

        $user = new UserService()->getUserAccount($uid);

        if (!$user || $user->status !== AccountStatus::PENDING) {
            throw new InvalidTokenException();
        }

        return $user->login;
    }

    public function deletePasswordInitializationToken(string $token): void
    {
        $this->tokenRepository->deleteToken(TokenTypes::PASSWORD_INITIALIZATION, $token);
    }

    private function makeToken(): string
    {
        return \bin2hex(\random_bytes(16));
    }
}
