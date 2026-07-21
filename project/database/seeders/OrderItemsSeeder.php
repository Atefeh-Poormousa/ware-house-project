<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class OrderItemsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $user = DB::table('users')->where('email', 'test@example.com')->first();
        $productIds = DB::table('products')->pluck('id')->toArray();

        if (empty($productIds)) {
            $this->command->error('No products found! Please run ProductSeeder first.');
            return;
        }

        DB::table('order_items')->delete();

        $deliveryTypes = ['standard', 'express', 'same_day', 'pickup'];
//        $sellingTypes = ['sale', 'rental'];

//        $numberOfItems = rand(3, 5);
        $selectedProducts = array_rand(array_flip($productIds), min(5, count($productIds)));

        if (!is_array($selectedProducts)) {
            $selectedProducts = [$selectedProducts];
        }

        DB::table('orders')->insert(['user_id' => $user->id]);
        $order = DB::table('orders')->first();


        foreach ($selectedProducts as $productId) {
            $product = DB::table('products')->where('id', $productId)->first();

            if (!$product) continue;

            $quantity = rand(1, 3);
            $deliveryType = $deliveryTypes[array_rand($deliveryTypes)];
//            $sellingType = $sellingTypes[array_rand($sellingTypes)];
            $sellingType = 'sale';
            $discount = rand(0, 1) ? rand(5, 20) : 0;


            DB::table('order_items')->insert([
                'order_id'   => $order->id,
                'product_id' => $productId,
                'quantity' => $quantity,
                'delivery_type' => $deliveryType,
                'selling_type' => $sellingType,
                'discount' => $discount,
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }

        $this->command->info("Created cart items for user: Test User");
        $this->command->info("Total items created: " . count($selectedProducts));

    }
}
