<?php

namespace App\Helpers\LinkValidation;
use App\Helpers\LinkValidation\Handler;
use Override;

abstract class AbstractHandler implements Handler
{
    private ?Handler $nextHandler = null;

    #[Override]
    public function handle(string $url)
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($url);
        }

        return true;
    }

    public function setNext(Handler $handler)
    {
        $this->nextHandler = $handler;

        return $handler;
    }
}
