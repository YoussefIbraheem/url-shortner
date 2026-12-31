<?php

namespace App\Helpers\LinkValidation;
use App\Helpers\LinkValidation\Handler;
use Override;

abstract class AbstractHandler implements Handler
{
    private ?Handler $nextHandler = null;

    #[Override]
    public function handle(string $link)
    {
        if ($this->nextHandler) {
            return $this->nextHandler->handle($link);
        }

        return true;
    }

    public function setNext(Handler $handler)
    {
        $this->nextHandler = $handler;

        return $handler;
    }
}
