<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'System Administrator',
            'email' => 'presvaldezats1212@gmail.com',
            'password' => Hash::make('password123'), // Use a strong password
            'role' => 'admin',
            'status' => 'active',
        ]);
    }
}