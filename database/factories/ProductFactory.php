<?php

namespace Database\Factories;
use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory {

    public function definition()
    {
        return [
            'name'=>ucfirst($this->faker->words(3,true)),
            'category_id'=>Category::inRandomOrder()->first()->id ?? Category::factory(),
            'price'=>$this->faker->randomFloat(2, 10, 1000),
        ];
    }
}
