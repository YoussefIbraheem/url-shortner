<?php

namespace App\Helpers\LinkValidation\Validators;

use App\Helpers\LinkValidation\AbstractHandler;
use Illuminate\Validation\ValidationException;
use Override;

class IpValidator extends AbstractHandler
{

    #[Override]
    public function handle(string $link)
    {
        $host = trim((string) parse_url($link, PHP_URL_HOST), '[]');

        if (filter_var($host, FILTER_VALIDATE_IP)) {
            $isPublic = filter_var(
                $host,
                FILTER_VALIDATE_IP,
                FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE
            );

            if (!$isPublic) {
                throw ValidationException::withMessages([
                    'url' => 'Private or reserved IP addresses are not allowed.',
                ]);
            }
        }

        return parent::handle($link);
    }
}
