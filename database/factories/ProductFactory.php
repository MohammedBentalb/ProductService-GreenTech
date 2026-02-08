<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            "name" => fake()->name(),
            "description" => fake()->text(),
            "price" => fake()->randomFloat(2, 10, 16),
            "image" => "test.jpg",
            "stock" => fake()->numberBetween(),
            "category_id" => Category::factory()
        ];
    }
}
