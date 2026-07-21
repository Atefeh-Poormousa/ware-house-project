<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;


class ProductSeeder extends Seeder
{
    public function run(): void
    {

        $categories = DB::table('categories')
            ->whereNotNull('parent_id')
            ->pluck('id', 'name')
            ->toArray();

        $this->seedSpecificProducts($categories);
    }
    private function seedSpecificProducts($categories)
    {
        $specificProducts = [
            [
                'name' => 'Premium LivingRoom Sofa',
                'category' => 'LivingRoom',
                'price' => 2999.99,
                'stock' => 10,
                'code' => 'PRD-LUX01'
            ],
            [
                'name' => 'Oak Bedroom Dresser',
                'category' => 'Bedroom',
                'price' => 899.99,
                'stock' => 15,
                'code' => 'PRD-OAK01'
            ],
            [
                'name' => 'DiningRoom Dining Chair Set',
                'category' => 'DiningRoom',
                'price' => 399.99,
                'stock' => 25,
                'code' => 'PRD-ERG01'
            ],
            [
                'name' => 'DiningRoom Buffet Table',
                'category' => 'DiningRoom',
                'price' => 1499.99,
                'stock' => 8,
                'code' => 'PRD-BED01'
            ],
            [
                'name' => 'Kitchen Island Cart',
                'category' => 'Kitchen',
                'price' => 2499.99,
                'stock' => 5,
                'code' => 'PRD-RUG01'
            ],
        ];

        foreach ($specificProducts as $product) {
            if (isset($categories[$product['category']])) {
                DB::table('products')->insert([
                    'name' => $product['name'],
                    'code' => $product['code'],
                    'price' => $product['price'],
                    'stock' => $product['stock'],
                    'cat_id' => $categories[$product['category']],
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            }
        }
    }
}
