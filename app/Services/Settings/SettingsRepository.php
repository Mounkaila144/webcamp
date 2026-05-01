<?php

namespace App\Services\Settings;

use Illuminate\Support\Facades\DB;

class SettingsRepository
{
    public function get(string $key, mixed $default = null): mixed
    {
        $row = DB::table('settings')->where('key', $key)->first();

        if ($row === null) {
            return $default;
        }

        $decoded = json_decode($row->value, true);
        return $decoded ?? $row->value;
    }

    public function set(string $key, mixed $value): void
    {
        DB::table('settings')->upsert(
            [[
                'key'        => $key,
                'value'      => json_encode($value),
                'updated_at' => now(),
            ]],
            ['key'],
            ['value', 'updated_at'],
        );
    }
}
