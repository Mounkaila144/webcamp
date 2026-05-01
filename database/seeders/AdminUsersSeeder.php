<?php

namespace Database\Seeders;

use App\Models\AdminUser;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class AdminUsersSeeder extends Seeder
{
    /**
     * 5 PTR Niger administrators. Replace placeholder emails / names with the
     * real list before production deploy (Day 5). The seeder is idempotent —
     * running it twice will not create duplicates and will not regenerate
     * existing passwords.
     */
    public function run(): void
    {
        $admins = [
            ['name' => 'Aïcha Superadmin',    'email' => 'aicha@ptr-niger.local',  'role' => 'superadmin'],
            ['name' => 'Admin PTR Niger 2',   'email' => 'admin2@ptr-niger.local', 'role' => 'admin'],
            ['name' => 'Admin PTR Niger 3',   'email' => 'admin3@ptr-niger.local', 'role' => 'admin'],
            ['name' => 'Admin PTR Niger 4',   'email' => 'admin4@ptr-niger.local', 'role' => 'admin'],
            ['name' => 'Admin PTR Niger 5',   'email' => 'admin5@ptr-niger.local', 'role' => 'admin'],
        ];

        $created = [];

        foreach ($admins as $data) {
            $existing = AdminUser::where('email', $data['email'])->first();

            if ($existing) {
                continue;
            }

            $plainPassword = Str::password(16);

            AdminUser::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $plainPassword,
                'role' => $data['role'],
                'is_active' => true,
            ]);

            $created[] = ['email' => $data['email'], 'password' => $plainPassword];
        }

        if ($created !== [] && $this->command !== null) {
            $this->command->info('-- Generated admin passwords (note them now, they will not be shown again) --');
            foreach ($created as $row) {
                $this->command->info(sprintf('  %-30s  %s', $row['email'], $row['password']));
            }
            $this->command->info('--');
        }
    }
}
