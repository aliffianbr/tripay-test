<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition(): array
    {
        $name = fake()->words(3, true);

        return [
            'sku' => strtoupper(fake()->unique()->bothify('SKU-####')),
            'name' => ucfirst($name),
            'price' => fake()->numberBetween(10000, 500000),
            'reference' => strtoupper(fake()->unique()->bothify('REF-####')),
        ];
    }
}
