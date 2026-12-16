<?php

declare(strict_types=1);

namespace App\Core\Interfaces;

interface Email
{
    /**
     * Retourne le sujet de l'e-mail.
     */
    public function getSubject(): string;

    /**
     * Retourne le corps de l'e-mail au format HTML.
     */
    public function getBody(): string;

    /**
     * Retourne le corps alternatif de l'e-mail au format texte.
     */
    public function getAltBody(): string;
}
