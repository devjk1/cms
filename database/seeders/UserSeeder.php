<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
//        $super_admin = User::create([
//            'name' => config('auth.admin.name'),
//            'email' => config('auth.admin.email'),
//            'password' => Hash::make(config('auth.admin.password')),
//        ]);
//        $super_admin->assignRole('Super Admin');

//        $admin = User::create([
//            'name' => 'Admin',
//            'email' => 'admin@test.com',
//            'password' => Hash::make(config('auth.admin.password')),
//        ]);
//        $admin->assignRole('Admin');
//
//        $editor = User::create([
//            'name' => 'Editor user',
//            'email' => 'editor@test.com',
//            'password' => Hash::make(config('auth.admin.password')),
//        ]);
//        $editor->assignRole('Editor');
//
//        $writer = User::create([
//            'name' => 'Writer user',
//            'email' => 'writer@test.com',
//            'password' => Hash::make(config('auth.admin.password')),
//        ]);
//        $writer->assignRole('Writer');
    }
}
