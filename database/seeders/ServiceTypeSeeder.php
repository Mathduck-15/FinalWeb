<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ServiceType;

class ServiceTypeSeeder extends Seeder
{
    public function run(): void
    {
        $items = [
            ['name' => 'Plumber', 'description' => 'Plumbing services'],
            ['name' => 'Electrician', 'description' => 'Electrical services'],
            ['name' => 'Technician', 'description' => 'General technician services'],
        ];

        foreach ($items as $item) {
            ServiceType::firstOrCreate(['name' => $item['name']], $item);
        }
    }
}
