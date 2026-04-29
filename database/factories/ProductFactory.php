<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraph,
            'price' => $this->faker->randomFloat(2, 100, 10000),
            'discount_percent' => $this->faker->optional(0.3, 0)->numberBetween(5, 50),
            'stock' => $this->faker->numberBetween(0, 20),
            'image' => null,
        ];
    }
}