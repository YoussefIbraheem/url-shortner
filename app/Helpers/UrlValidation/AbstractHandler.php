<?php

namespace App\Services\UrlValidation;

use App\Services\UrlValidation\Handler;
use Override;

class AbstractHandler implements Handler
{
    private ?Handler $nextHandler = null;

    #[Override]
    public function handle(string $url)
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($url);
        }

        return null;
    }

    public function setNext(Handler $handler)
    {
        $this->nextHandler = $handler;

        return $handler;
    }
}
