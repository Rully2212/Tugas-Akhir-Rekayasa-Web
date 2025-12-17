<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class AdminUserSeeder extends Seeder
{
    public function run()
    {
        User::create([
            'name' => 'Admin App',
            'email' => 'admin@tester.com', // Email Login
            'password' => Hash::make('secret123'), // Password Login
        ]);
    }
}