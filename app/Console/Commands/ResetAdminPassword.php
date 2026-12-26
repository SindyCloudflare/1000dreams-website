<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:reset-password {--email= : The user email address} {--password= : The new password (random if omitted)} {--role= : The user role}')]
#[Description('Reset a user password (useful for admin account recovery)')]
class ResetAdminPassword extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->option('email');

        if (blank($email)) {
            $this->error('The --email option is required.');

            return self::FAILURE;
        }

        $user = User::where('email', $email)->first();

        if (! $user) {
            $this->error("No user found with email: {$email}");

            return self::FAILURE;
        }

        $password = $this->option('password') ?? substr(Str::uuid(), 0, 8);
        $role = $this->option('role');

        $user->update(['password' => $password]);

        if (filled($role)) {
            $user->update(['role' => $role]);
        }

        $this->info('Password reset successfully.');
        $this->table(
            ['Key', 'Value'],
            [
                ['Email', $user->email],
                ['Name', $user->name],
                ['Role', $user->role->value],
                ['Password', $password],
            ]
        );

        return self::SUCCESS;
    }
}
