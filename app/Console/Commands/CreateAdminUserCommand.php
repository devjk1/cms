<?php

namespace App\Console\Commands;

use App\Models\User;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class CreateAdminUserCommand extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'create:admin
                            {name : Displayed name of your admin user}
                            {email : Email for login}
                            {password : Password for login}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create admin user with name, email, and password.';
    private array $rules = [
        'name'      => ['required', 'min:2', 'unique:users,name'],
        'email'     => ['required', 'email', 'unique:users,email'],
        'password'  => ['required', 'min:6'],
    ];

    /**
     * Execute the console command.
     */
    public function handle(): int
    {
        $validator = Validator::make([
            'name'      => $this->argument('name'),
            'email'     => $this->argument('email'),
            'password'  => $this->argument('password'),
        ], $this->rules);

        try {
            $userData = $validator->validated();
            $userData['password'] = Hash::make($userData['password']);
            $admin = User::create([
                'name'      => $userData['name'],
                'email'     => $userData['email'],
                'password'  => $userData['password'],
            ]);
            $admin->assignRole('Super Admin');

            $this->info('User created.');
        } catch (\Exception $e) {
            $this->error("ERROR: {$e->getMessage()} [Code: {$e->getCode()}]");
            return 1;
        }

        return 0;
    }
}
