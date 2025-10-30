<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Product;

class DemoSeeder extends Seeder
{
    public function run()
    {
        // Create 5 demo customers (using factory)
        Customer::factory()->count(5)->create();

        // Insert 8 demo products
        Product::insert([
            ['name' => 'Website Design', 'price' => 200.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Logo Design', 'price' => 50.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Hosting (1 year)', 'price' => 120.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Consultation', 'price' => 40.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Maintenance', 'price' => 60.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Domain (1 year)', 'price' => 15.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'SEO Pack', 'price' => 150.00, 'created_at' => now(), 'updated_at' => now()],
            ['name' => 'Custom Feature', 'price' => 300.00, 'created_at' => now(), 'updated_at' => now()],
        ]);
    }
}
