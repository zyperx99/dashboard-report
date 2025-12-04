<?php

namespace Database\Factories;
use App\Models\Customer;
use Illuminate\Database\Eloquent\Factories\Factory;

class OrderFactory extends Factory {
    
    public function definition()
    {
        return [
            'customer_id'=>Customer::inRandomOrder()->first()->id ?? Customer::factory(),
            'order_date'=>$this->faker->dateTimeBetween('-60 days','now')->format('Y-m-d'),
            'total_amount'=>0,
        ];
    }
}
