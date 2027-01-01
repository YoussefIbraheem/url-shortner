<?php

namespace App\Services;

use App\Models\Link;
use App\Rules\LinkRedirectValidationRule;
use Illuminate\Validation\ValidationException;

class RedirectLink
{
    /**
     * Create a new class instance.
     */
    public function execute(string $shortCode)
    {

        $link = Link::query()->where('short_code', $shortCode)->first();

        (new LinkRedirectValidationRule)->validate('link', $link, function ($message) {
            throw ValidationException::withMessages([
                'custom_alias' => [$message],
            ]);
        });

        return $link->destination_url;
    }
}
