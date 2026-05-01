<?php

namespace App\Support;

class PhoneNumberNiger
{
    private const MOBILE_PREFIXES = ['8', '9', '7', '6'];

    public static function normalize(string $raw): ?string
    {
        $digits = preg_replace('/\D+/', '', $raw) ?? '';

        if ($digits === '') {
            return null;
        }

        $digits = preg_replace('/^00/', '', $digits);

        if (str_starts_with($digits, '227')) {
            $digits = substr($digits, 3);
        }

        if (strlen($digits) !== 8) {
            return null;
        }

        if (! in_array($digits[0], self::MOBILE_PREFIXES, true)) {
            return null;
        }

        return '+227' . $digits;
    }

    public static function isValid(string $raw): bool
    {
        return self::normalize($raw) !== null;
    }
}
