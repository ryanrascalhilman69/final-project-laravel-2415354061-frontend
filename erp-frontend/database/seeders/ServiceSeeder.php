<?php

namespace Database\Seeders;

use App\Models\Service;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ServiceSeeder extends Seeder
{
    public function run(): void
    {
        Service::create([
            'name' => 'Service A',
            'price' => 100000,
            'status' => 'Active',
        ]);

        Service::create([
            'name' => 'Service B',
            'price' => 250000,
            'status' => 'Active',
        ]);

        Service::create([
            'name' => 'Service C',
            'price' => 450000,
            'status' => 'Active',
        ]);
    }
}
