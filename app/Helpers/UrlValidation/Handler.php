<?php

namespace App\Helpers\UrlValidation;

interface Handler
{
    public function handle(string $url);
    public function setNext(Handler $handler);

}
