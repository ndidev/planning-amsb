<?php

declare(strict_types=1);

namespace App\Email;

use App\Core\Array\Environment;
use App\Core\Array\Server;
use App\Entity\User;

final class PasswordInitializationEmail extends BaseEmail
{
    public function __construct(User $user, string $token)
    {
        parent::__construct();

        $this->setSubject("Initialisation du mot de passe");

        $initializationLink = $this->makeInitializationLink($token);

        $body = $this->twig->render('emails/password-initialization.html.twig', [
            'initializationLink' => $initializationLink,
            'expiration' => Environment::getInt("PASSWORD_INITIALIZATION_TOKEN_EXPIRATION", 3600),
            'user' => $user,
        ]);
        $this->setBody($body);

        $this->setAltBody("Bonjour {$user->name},\n\nVeuillez utiliser le lien suivant pour initialiser votre mot de passe : {$initializationLink}");
    }

    private function makeInitializationLink(string $token): string
    {
        $url = Server::getString('REQUEST_SCHEME') . "://" . \explode(":", Server::getString('HTTP_HOST'))[0];

        return $url . "/password-initialization?token=" . $token;
    }
}
