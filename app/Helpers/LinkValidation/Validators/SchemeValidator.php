<?php

namespace App\Helpers\LinkValidation\Validators;

use App\Helpers\LinkValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class SchemeValidator extends AbstractHandler
{
    #[Override]
    public function handle(string $link)
    {
        $scheme = strtolower((string) parse_url($link, PHP_URL_SCHEME));

        if (!in_array($scheme, ['http', 'https'], true)) {
            throw ValidationException::withMessages([
                'url' => 'The URL must use http or https.',
            ]);
        }

        return parent::handle($link);
    }
}
