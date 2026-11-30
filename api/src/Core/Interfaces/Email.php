<?php

declare(strict_types=1);

namespace App\Core\Interfaces;

interface Email
{
    public function getSubject(): string;

    public function getBody(): string;

    public function getAltBody(): string;
}
