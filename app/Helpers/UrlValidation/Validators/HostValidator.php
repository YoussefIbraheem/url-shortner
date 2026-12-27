<?php

namespace App\Services\UrlValidation\Validators;

use App\Services\UrlValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class SchemeValidator extends AbstractHandler
{
    #[Override]
    public function handle(string $url)
    {
         $host = strtolower(trim((string) parse_url($url, PHP_URL_HOST), '[]'));

        if ($host === '' || $host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local')) {
            throw ValidationException::withMessages([
                'url' => 'Localhost or local network domains are not allowed.',
            ]);
        }

        return parent::handle($url);
    }
}
