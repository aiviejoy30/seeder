<?php

namespace Database\Seeders;

use App\Models\Sale;
use Illuminate\Database\Seeder;

class SaleSeeder extends Seeder
{
    public function run(): void
    {
        $products = ['Laptop', 'Smartphone', 'Headphones', 'Monitor', 'Keyboard'];

        foreach ($products as $product) {
        
            Sale::factory()->count(10)->create([
                'product' => $product,
            ]);
        }
    }
}