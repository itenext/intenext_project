<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminUserSeeder extends Seeder
{
    /**
     * Creates the first Super Admin from ADMIN_NAME / ADMIN_EMAIL / ADMIN_PASSWORD in .env.
     * No password is stored in source code. If these are missing, nothing is created.
     */
    public function run(): void
    {
        $email = env('ADMIN_EMAIL');
        $password = env('ADMIN_PASSWORD');

        if (! $email || ! $password) {
            $this->command?->warn('ADMIN_EMAIL / ADMIN_PASSWORD not set in .env - admin user NOT created.');

            return;
        }

        if (strlen($password) < 12) {
            $this->command?->error('ADMIN_PASSWORD must be at least 12 characters - admin user NOT created.');

            return;
        }

        if (User::where('email', $email)->exists()) {
            $this->command?->info("Admin user {$email} already exists - left unchanged.");

            return;
        }

        User::forceCreate([
            'name' => env('ADMIN_NAME', 'Super Admin'),
            'email' => $email,
            'password' => Hash::make($password),
            'role' => 'super_admin',
            'is_active' => true,
            'email_verified_at' => now(),
        ]);

        $this->command?->info("Super Admin created: {$email}");
    }
}
