<?php

namespace Database\Factories;

use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Review>
 */
class ReviewFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $text = fake()->sentence(16);

        return [
            'user_id' => User::factory(),
            'product_id' => Product::factory(),
            'order_id' => Order::factory()->delivered(),
            'rating' => fake()->numberBetween(3, 5),
            'original_review_text' => $text,
            'review_text' => $text,
            'is_edited' => false,
            'is_visible' => true,
            'moderation_note' => null,
            'edited_at' => null,
        ];
    }
}
