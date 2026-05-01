<?php

namespace App\Rules;

use App\Support\PhoneNumberNiger;
use Closure;
use Illuminate\Contracts\Validation\ValidationRule;

class PhoneNumberNigerRule implements ValidationRule
{
    public function validate(string $attribute, mixed $value, Closure $fail): void
    {
        if (! is_string($value) || ! PhoneNumberNiger::isValid($value)) {
            $fail('Le numéro de téléphone doit être un mobile nigérien valide (ex. 90 12 34 56 ou +227 90 12 34 56).');
        }
    }
}
