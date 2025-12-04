<?php
namespace Database\Seeders;
use Illuminate\Database\Seeder;
use App\Models\Customer;
use App\Models\Category;
use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;

class DatabaseSeeder extends Seeder {
    public function run() {
        Category::factory()->count(6)->create()->each(function($c){
            Product::factory()->count(8)->create(['category_id'=>$c->id]);
        });

        Customer::factory()->count(50)->create();

        Order::factory()->count(400)->create()->each(function($order){
            $itemsCount = rand(1,5);
            $total = 0;
            for ($i = 0; $i < $itemsCount; $i++) {
                $product = Product::inRandomOrder()->first();
                $qty = rand(1,5);
                $unit = $product->price;
                OrderItem::create([
                    'order_id' => $order->id,
                    'product_id' => $product->id,
                    'quantity' => $qty,
                    'unit_price' => $unit,
                ]);
                $total += $unit * $qty;
            }
            $order->update(['total_amount' => $total]);
        });
    }
}