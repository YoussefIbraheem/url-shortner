<?php

namespace App\Rules;

use Closure;
use Illuminate\Contracts\Validation\ValidationRule;
use Illuminate\Translation\PotentiallyTranslatedString;

class LinkExpirationRuleValidation implements ValidationRule
{
    /**
     * Run the validation rule.
     *
     * @param  Closure(string, ?string=): PotentiallyTranslatedString  $fail
     */
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        $date = \DateTime::createFromFormat('Y-m-d', $value);
        if (!$date || $date <= new \DateTime()) {
            $fail('The :attribute must be a valid future date in the format Y-m-d');
        }
    }
}
