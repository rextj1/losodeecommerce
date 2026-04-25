<?php

namespace Database\Factories;

use App\Models\Product;
use App\Models\Vendor;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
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
            'vendor_id' => Vendor::factory(),
         'name' => ucwords(fake()->safeColorName() . ' ' . fake()->word()),
            'description' => fake()->optional()->paragraph(),
            'price' => fake()->randomFloat(2, 1, 5000),
            'stock_quantity' => fake()->numberBetween(0, 200),
            'status' => fake()->randomElement([Product::STATUS_ACTIVE, Product::STATUS_INACTIVE]),
        ];
    }
}
