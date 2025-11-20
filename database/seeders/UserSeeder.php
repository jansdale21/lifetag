<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        User::create([
            'name' => 'Admin User',
            'email' => 'admin@lifetag.com',
            'password' => Hash::make('password'),
            'role' => 'admin',
            'email_verified_at' => now(),
        ]);

        // Create Parent User
        User::create([
            'name' => 'Parent User',
            'email' => 'parent@lifetag.com',
            'password' => Hash::make('password'),
            'role' => 'parent',
            'email_verified_at' => now(),
        ]);

        // Create Healthcare Provider User
        User::create([
            'name' => 'Dr. John Smith',
            'email' => 'doctor@lifetag.com',
            'password' => Hash::make('password'),
            'role' => 'staff',
            'email_verified_at' => now(),
        ]);
    }
}
