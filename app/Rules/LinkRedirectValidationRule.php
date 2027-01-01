<?php

namespace App\Rules;

use App\Enums\LinkStatus;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Support\Carbon;
use Illuminate\Translation\PotentiallyTranslatedString;

class LinkRedirectValidationRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if ($value === null) {
            $fail('The link does not exist.');

            return;
        }

        if ($value->expires_at !== null && Carbon::parse($value->expires_at)->isPast()) {
            $fail('The link has expired. The link is no longer valid for redirection.');
        }

        if ($value->status == LinkStatus::PAUSED->value) {
            $fail('The link is paused. The link is no longer valid for redirection.');
        }
    }
}
