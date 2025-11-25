<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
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
        'name'        => fake()->words(3, true),
        'description' => fake()->sentence(12),
        'image_url'   => 'https://picsum.photos/seed/'.fake()->uuid().'/600/600',
        'category'    => fake()->randomElement(['Apparel','Accessories','Home']),
        'price_cents' => fake()->numberBetween(599, 4999),
        'sku'         => strtoupper(fake()->bothify('SKU-####')),
    ];
}
}
