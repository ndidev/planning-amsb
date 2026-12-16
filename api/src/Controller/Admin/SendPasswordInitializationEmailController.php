<?php

// Path: api/src/Controller/Admin/SendPasswordInitializationEmailController.php

declare(strict_types=1);

namespace App\Controller\Admin;

use App\Controller\Controller;
use App\Core\Exceptions\Client\Auth\AdminException;
use App\Core\Exceptions\Client\BadRequestException;
use App\Core\HTTP\HTTPResponse;
use App\Service\UserService;

final class SendPasswordInitializationEmailController extends Controller
{
    private UserService $userService;

    public function __construct()
    {
        parent::__construct("OPTIONS, POST");

        if ($this->user->isAdmin === false) {
            throw new AdminException();
        }

        $this->userService = new UserService($this->user);

        $this->processRequest();
    }

    private function processRequest(): void
    {
        switch ($this->request->getMethod()) {
            case 'OPTIONS':
                $this->response
                    ->setCode(HTTPResponse::HTTP_NO_CONTENT_204)
                    ->addHeader("Allow", $this->supportedMethods);
                break;

            case 'POST':
                $this->sendPasswordInitializationEmail();
                break;

            default:
                $this->response
                    ->setCode(HTTPResponse::HTTP_METHOD_NOT_ALLOWED_405)
                    ->addHeader("Allow", $this->supportedMethods);
                break;
        }
    }

    /**
     * Envoie un e-mail de réinitialisation du mot de passe.
     */
    public function sendPasswordInitializationEmail(): void
    {
        $input = $this->request->getBody();

        /** @var string $uid */
        $uid = $input->getString('uid');

        if (!$uid) {
            throw new BadRequestException("L'identifiant de l'utilisateur est obligatoire.");
        }

        $user = $this->userService->getUserAccount($uid);

        if (!$user) {
            throw new BadRequestException("Utilisateur introuvable.");
        }

        $this->userService->sendPasswordInitializationEmail($user);

        $this->response->setCode(HTTPResponse::HTTP_CREATED_201);
    }
}
