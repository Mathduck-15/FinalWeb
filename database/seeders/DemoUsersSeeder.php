<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use Illuminate\Support\Facades\Hash;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Create Admin User
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'System Admin',
                'phone' => '+1234567890',
                'password' => Hash::make('password'),
                'role' => 'admin',
                'email_verified_at' => now(),
            ]
        );

        // Create Demo Customer
        User::firstOrCreate(
            ['email' => 'customer@example.com'],
            [
                'name' => 'John Customer',
                'phone' => '+1987654321',
                'password' => Hash::make('password'),
                'role' => 'customer',
                'email_verified_at' => now(),
            ]
        );

        // Create Demo Technicians
        $technicians = [
            [
                'name' => 'Jane Plumber',
                'email' => 'plumber@example.com',
                'phone' => '+1555123456',
                'service' => 'Plumber',
            ],
            [
                'name' => 'Bob Electrician',
                'email' => 'electrician@example.com',
                'phone' => '+1555234567',
                'service' => 'Electrician',
            ],
            [
                'name' => 'Alice Technician',
                'email' => 'technician@example.com',
                'phone' => '+1555345678',
                'service' => 'Technician',
            ],
        ];


        foreach ($technicians as $tech) {
            $user = User::firstOrCreate(
                ['email' => $tech['email']],
                [
                    'name' => $tech['name'],
                    'phone' => $tech['phone'],
                    'password' => Hash::make('password'),
                    'role' => 'technician',
                    'email_verified_at' => now(),
                ]
            );

            // Get service type ID
            $serviceType = \App\Models\ServiceType::where('name', $tech['service'])->first();

            // Create worker profile
            \App\Models\WorkerProfile::firstOrCreate(
                ['user_id' => $user->id],
                [
                    'service_type_id' => $serviceType ? $serviceType->id : null,
                    'status' => 'Active',
                ]
            );
        }
    }
}
