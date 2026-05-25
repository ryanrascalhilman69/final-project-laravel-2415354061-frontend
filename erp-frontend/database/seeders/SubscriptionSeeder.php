<?php

namespace Database\Seeders;

use App\Models\Subscription;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class SubscriptionSeeder extends Seeder
{
    public function run(): void
    {
        Subscription::create([
            'customer_id' => 1,
            'service_id' => 1,
            'start_date' => '2026-01-01',
            'end_date' => '2027-01-01',
            'status' => 'Active',
        ]);

        Subscription::create([
            'customer_id' => 2,
            'service_id' => 2,
            'start_date' => '2026-02-15',
            'end_date' => '2027-02-15',
            'status' => 'Trial',
        ]);
    }
}
