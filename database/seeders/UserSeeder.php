<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class UserSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create Admin User
        \App\Models\User::create([
            'name' => 'Admin User',
            'email' => 'admin@example.com',
            'password' => bcrypt('password'),
            'role' => 'admin',
        ]);

        // Create Customer Users
        \App\Models\User::create([
            'name' => 'Customer One',
            'email' => 'customer1@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);

        \App\Models\User::create([
            'name' => 'Customer Two',
            'email' => 'customer2@example.com',
            'password' => bcrypt('password'),
            'role' => 'customer',
        ]);
    }
}
