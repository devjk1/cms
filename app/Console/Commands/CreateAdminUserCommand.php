<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;

class CreateAdminUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:admin {name=Admin} {email=admin@test.com} {password=password}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create admin user with name, email, and password.';

    /**
     * Execute the console command.
     */
    public function handle(): void
    {
        $name       = $this->argument('name');
        $email      = $this->argument('email');
        $password   = $this->argument('password');

        $admin = User::create([
            'name'      => $name,
            'email'     => $email,
            'password'  => Hash::make($password),
        ]);

        $admin->assignRole('Super Admin');
    }
}
