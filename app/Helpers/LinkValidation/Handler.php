<?php

namespace App\Helpers\LinkValidation;

interface Handler
{
    public function handle(string $link);
    public function setNext(Handler $handler);

}
