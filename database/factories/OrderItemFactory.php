<?php

namespace Database\Factories;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderItemFactory extends Factory {
    
    public function definition()
    {
        $product = Product::inRandomOrder()->first() ?? Product::factory();
        $qty = $this->faker->numberBetween(1,5);
        return [
            'order_id'=>Order::inRandomOrder()->first()->id ?? Order::factory(),
            'product_id'=>$product->id ?? $product,
            'quantity'=>$qty,
            'unit_price'=>$product->price ?? $this->faker->randomFloat(2, 10, 500),
        ];
    }
}