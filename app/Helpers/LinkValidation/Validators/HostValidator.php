<?php

namespace App\Helpers\LinkValidation\Validators;

use App\Helpers\LinkValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class HostValidator extends AbstractHandler
{
    #[Override]
    public function handle(string $link)
    {
         $host = strtolower(trim((string) parse_url($link, PHP_URL_HOST), '[]'));

        if ($host === '' || $host === 'localhost' || str_ends_with($host, '.localhost') || str_ends_with($host, '.local')) {
            throw ValidationException::withMessages([
                'url' => 'Localhost or local network domains are not allowed.',
            ]);
        }

        return parent::handle($link);
    }
}
