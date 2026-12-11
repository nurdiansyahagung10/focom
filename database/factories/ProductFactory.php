<?php

namespace Database\Factories;

use App\Enums\ProductUnit;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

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
        $name = Str::title(fake()->unique()->words(2, true)).' Fruit';

        return [
            'category_id' => Category::factory(),
            'seller_id' => User::factory()->admin(),
            'name' => $name,
            'slug' => Str::slug($name).'-'.fake()->unique()->numberBetween(100, 9999),
            'sku' => 'FM-'.strtoupper(fake()->unique()->bothify('???-####')),
            'short_description' => fake()->sentence(12),
            'description' => fake()->paragraphs(2, true),
            'specifications' => [
                'Origin' => fake()->randomElement(['Malang, East Java', 'Lembang, West Java', 'Probolinggo, East Java', 'Lampung']),
                'Storage' => 'Keep refrigerated at 4°C–8°C',
                'Shelf Life' => '5–7 days',
            ],
            'price' => fake()->numberBetween(18, 95) * 1000,
            'unit' => fake()->randomElement(ProductUnit::cases()),
            'unit_weight_grams' => fake()->randomElement([250, 500, 1000]),
            'stock' => fake()->numberBetween(12, 80),
            'low_stock_threshold' => 10,
            'sold_count' => fake()->numberBetween(5, 250),
            'is_featured' => fake()->boolean(30),
            'is_active' => true,
        ];
    }

    public function outOfStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock' => 0,
        ]);
    }

    public function lowStock(): static
    {
        return $this->state(fn (array $attributes): array => [
            'stock' => 4,
            'low_stock_threshold' => 10,
        ]);
    }
}
