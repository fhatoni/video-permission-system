<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DefaultUsersSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create default admin user
        User::firstOrCreate(
            ['email' => 'admin@videohub.com'],
            [
                'name' => 'Administrator',
                'email' => 'admin@videohub.com',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create default customer user
        User::firstOrCreate(
            ['email' => 'customer@videohub.com'],
            [
                'name' => 'Customer Demo',
                'email' => 'customer@videohub.com',
                'password' => Hash::make('customer123'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Create additional sample customers
        $sampleCustomers = [
            ['name' => 'John Doe', 'email' => 'john@example.com'],
            ['name' => 'Jane Smith', 'email' => 'jane@example.com'],
            ['name' => 'Mike Johnson', 'email' => 'mike@example.com'],
        ];

        foreach ($sampleCustomers as $customer) {
            User::firstOrCreate(
                ['email' => $customer['email']],
                [
                    'name' => $customer['name'],
                    'email' => $customer['email'],
                    'password' => Hash::make('password123'),
                    'role' => 'customer',
                    'email_verified_at' => now(),
                ]
            );
        }

        $this->command->info('Default users created successfully!');
        $this->command->info('Admin: admin@videohub.com / admin123');
        $this->command->info('Customer: customer@videohub.com / customer123');
    }
}