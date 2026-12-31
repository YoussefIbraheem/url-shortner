<?php

namespace App\Helpers\LinkValidation;

interface Handler
{
    public function handle(string $url);
    public function setNext(Handler $handler);

}
