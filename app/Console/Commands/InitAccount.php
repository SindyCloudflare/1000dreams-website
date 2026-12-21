<?php

namespace App\Console\Commands;

use App\Enums\Role;
use App\Models\User;
use Illuminate\Console\Attributes\Description;
use Illuminate\Console\Attributes\Signature;
use Illuminate\Console\Command;
use Illuminate\Support\Str;

#[Signature('app:init-account')]
#[Description('Initialize admin account')]
class InitAccount extends Command
{
    /**
     * Execute the console command.
     */
    public function handle()
    {
        // random initial password
        $initialPassword = substr(Str::uuid(), 0, 8);
        $adminUser = User::firstOrCreate(
            [
                'email' => 'pointone@true.com'
            ],
            [
                'name' => 'PointOne',
                'password' => $initialPassword,
                'role' => Role::SuperAdmin,
            ]
        );

        $this->info("Email\t\t: " . $adminUser->email);
        $this->info("Password\t: " . ($adminUser->wasRecentlyCreated ? $initialPassword : '********'));
    }
}
