<?php

namespace App\Services\Voting;

class Hasher
{
    public static function hash(string $value): string
    {
        return hash_hmac('sha256', $value, (string) config('app.key'));
    }
}
