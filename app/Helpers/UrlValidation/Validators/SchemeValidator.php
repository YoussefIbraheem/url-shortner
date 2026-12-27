<?php

namespace App\Services\UrlValidation\Validators;

use App\Services\UrlValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class AllowedSchemeValidator extends AbstractHandler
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
