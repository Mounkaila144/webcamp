<?php

namespace App\Support;

use App\Models\Candidate;
use Illuminate\Support\Str;

class Slug
{
    private const MAX_NUMERIC_SUFFIX = 99;

    public static function generateUniqueForCandidate(string $firstName, string $lastName): string
    {
        $base = Str::slug($firstName . '-' . $lastName);

        if ($base === '') {
            $base = 'candidat';
        }

        if (! self::exists($base)) {
            return $base;
        }

        for ($i = 2; $i <= self::MAX_NUMERIC_SUFFIX; $i++) {
            $candidate = $base . '-' . $i;

            if (! self::exists($candidate)) {
                return $candidate;
            }
        }

        return $base . '-' . Str::lower(Str::random(6));
    }

    private static function exists(string $slug): bool
    {
        return Candidate::query()->where('slug', $slug)->exists();
    }
}
