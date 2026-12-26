<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:init-account {--email= : The admin email address} {--name= : The admin name} {--password= : The admin password (random if omitted)} {--role= : The admin role}')]
#[Description('Initialize or reset the admin account')]
class InitAccount extends Command
{
    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $email = $this->option('email') ?? 'pointone@true.com';
        $name = $this->option('name') ?? 'PointOne';
        $role = $this->option('role') ?? Role::SuperAdmin->value;
        $password = $this->option('password') ?? substr(Str::uuid(), 0, 8);

        $adminUser = User::firstOrCreate(
            ['email' => $email],
            [
                'name' => $name,
                'password' => $password,
                'role' => $role,
            ]
        );

        $created = $adminUser->wasRecentlyCreated;

        if (! $created) {
            $adminUser->update([
                'name' => $name,
                'password' => $password,
                'role' => $role,
            ]);
        }

        $this->info('Admin account initialized.');
        $this->table(
            ['Key', 'Value'],
            [
                ['Email', $adminUser->email],
                ['Name', $adminUser->name],
                ['Role', $adminUser->role->value],
                ['Password', $created ? $password : '********'],
            ]
        );

        if (! $created) {
            $this->warn('Existing account was updated with the new password.');
        }

        return self::SUCCESS;
    }
}
