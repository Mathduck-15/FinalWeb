<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DemoUsersSeeder extends Seeder
{
    public function run(): void
    {
        // Admin
        User::firstOrCreate(
            ['email' => 'admin@example.com'],
            [
                'name' => 'Admin User',
                'password' => Hash::make('password'),
                'role' => 'admin',
            ]
        );

        // Technician
        User::firstOrCreate(
            ['email' => 'tech@example.com'],
            [
                'name' => 'Technician User',
                'password' => Hash::make('password'),
                'role' => 'technician',
            ]
        );
    }
}
