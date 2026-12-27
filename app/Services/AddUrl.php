<?php

namespace App\Services;

use App\Helpers\UrlValidation\Validators\SchemeValidator;
use App\Helpers\UrlValidation\Validators\HostValidator;
use App\Helpers\UrlValidation\Validators\IpValidator;

class AddUrl
{
    public function execute(string $url): bool
    {
        $schemeCheck = new SchemeValidator();
        $hostCheck = new HostValidator();
        $ipCheck = new IpValidator();

        $schemeCheck->setNext($hostCheck)->setNext($ipCheck);

        $schemeCheck->handle($url);

        return true;
    }
}
