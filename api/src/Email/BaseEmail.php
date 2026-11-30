<?php

declare(strict_types=1);

namespace App\Email;

use App\Core\Interfaces\Email;
use App\Core\Twig\Twig;

abstract class BaseEmail implements Email
{
    private string $subject;
    private string $body;
    private string $altBody;

    protected Twig $twig;

    public function __construct()
    {
        $this->twig = new Twig(debug: true);
    }

    public function getSubject(): string
    {
        return $this->subject;
    }

    public function getBody(): string
    {
        return $this->body;
    }

    public function getAltBody(): string
    {
        return $this->altBody;
    }

    protected function setSubject(string $subject): void
    {
        $this->subject = $subject;
    }

    protected function setBody(string $body): void
    {
        $this->body = $body;
    }

    protected function setAltBody(string $altBody): void
    {
        $this->altBody = $altBody;
    }
}
