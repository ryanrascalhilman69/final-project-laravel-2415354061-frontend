<?php

namespace Database\Seeders;

use App\Models\Customer;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class CustomerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Customer::create([
            'customer_id' => '021423457',
            'name' => 'Alice Johnson',
            'email' => 'alice@gmail.com',
            'address' => 'Swan Street',
            'status' => 'Active',
        ]);

        Customer::create([
            'customer_id' => '021423458',
            'name' => 'Bob Smith',
            'email' => 'bob@gmail.com',
            'address' => 'Maple Avenue',
            'status' => 'Inactive',
        ]);
    }
}
