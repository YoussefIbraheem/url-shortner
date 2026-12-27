<?php

namespace App\Helpers\UrlValidation\Validators;

use App\Helpers\UrlValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class SchemeValidator extends AbstractHandler
{
    #[Override]
    public function handle(string $url)
    {
        $scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw ValidationException::withMessages([
                'url' => 'The URL must use http or https.',
            ]);
        }

        return parent::handle($url);
    }
}
