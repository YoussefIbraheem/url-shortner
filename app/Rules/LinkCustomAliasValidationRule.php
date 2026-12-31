<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class LinkCustomAliasValidationRule implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $regex = '/^[A-Za-z0-9_-]+\z/';

        if (!preg_match($regex, $value)) {
            $fail('The :attribute may only contain letters, numbers, dashes, and underscores.');
        }
    }
}
