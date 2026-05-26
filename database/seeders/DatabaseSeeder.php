<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Create Admin
        User::create([
            'name' => 'Admin User',
            'email' => 'presvaldezats1212@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'status' => 'active',
        ]);

        // 2. Create Technician
        User::create([
            'name' => 'Tech User',
            'email' => 'tech@system.com',
            'password' => Hash::make('password'),
            'role' => 'technician',
            'status' => 'active',
        ]);

        // 3. Create Employee
        User::create([
            'name' => 'Employee User',
            'email' => 'test@example.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'status' => 'active',
        ]);

        // 4. Create Another Employee
        User::create([
            'name' => 'John Paul Valdez',
            'email' => 'valconfi1212@gmail.com',
            'password' => Hash::make('password'),
            'role' => 'employee',
            'status' => 'active',
        ]);
    }
}