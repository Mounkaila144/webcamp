<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class SettingsSeeder extends Seeder
{
    public function run(): void
    {
        $defaults = [
            'registrations_open'              => true,
            'captcha_threshold_votes_per_min' => 15,
            'vote_window_hours'               => 24,
            'max_registrations'               => null,
            'whatsapp_template_registered'    => 'Bonjour {first_name}, votre inscription au WebCamp 2026 est bien enregistrée. Profil : {profile_url}',
        ];

        foreach ($defaults as $key => $value) {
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
}
