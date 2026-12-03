<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class AdminSetPassword extends Command
{
    protected $signature = 'admin:password
                            {email : Email of the existing admin user}
                            {--super : Also make this user an active Super Admin}';

    protected $description = 'Set or reset an admin password. The password is typed hidden and is never stored in a file.';

    public function handle(): int
    {
        $user = User::where('email', $this->argument('email'))->first();

        if (! $user) {
            $this->error('No user found with that email.');

            return self::FAILURE;
        }

        $password = (string) $this->secret('New password (at least 12 characters)');

        if (strlen($password) < 12) {
            $this->error('The password must be at least 12 characters. Nothing was changed.');

            return self::FAILURE;
        }

        if ($password !== (string) $this->secret('Confirm the password')) {
            $this->error('The passwords do not match. Nothing was changed.');

            return self::FAILURE;
        }

        $user->password = Hash::make($password);

        if ($this->option('super')) {
            $user->role = 'super_admin';
            $user->is_active = true;
        }

        $user->save();

        $this->info("Password updated for {$user->email} (role: {$user->role}).");

        return self::SUCCESS;
    }
}
