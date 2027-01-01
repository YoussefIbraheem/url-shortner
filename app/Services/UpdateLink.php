<?php

namespace App\Services;

use App\Enums\LinkStatus;
use App\Rules\LinkExpirationRuleValidation;
use Illuminate\Validation\ValidationException;

class UpdateLink
{
    /**
     * Create a new class instance.
     */
    public function execute(int $linkId, ?LinkStatus $status = null, ?string $expiresAt = null)
    {

        $link = \App\Models\Link::findOrFail($linkId);

        if ($status !== null) {
            $link->status = $status->value;
        }

        if ($expiresAt !== null) {

            (new LinkExpirationRuleValidation())->validate('expires_at', $expiresAt, function ($message) {
                throw ValidationException::withMessages([
                    'expires_at' => [$message],
                ]);
            });

            $link->expires_at = $expiresAt;
        }

        $link->save();

        return $link;
    }
}
