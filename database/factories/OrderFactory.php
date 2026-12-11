<?php

namespace Database\Factories;

use App\Enums\OrderStatus;
use App\Enums\ShippingMethod;
use App\Models\Order;
use App\Models\User;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Order>
 */
class OrderFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->numberBetween(50, 250) * 1000;
        $shipping = ShippingMethod::Regular->cost();

        return [
            'order_number' => 'FM-'.now()->format('Ymd').'-'.strtoupper(Str::random(6)),
            'user_id' => User::factory(),
            'status' => OrderStatus::Pending,
            'subtotal' => $subtotal,
            'shipping_cost' => $shipping,
            'total' => $subtotal + $shipping,
            'shipping_method' => ShippingMethod::Regular,
            'shipping_recipient' => fake()->name(),
            'shipping_phone' => '08'.fake()->numerify('##########'),
            'shipping_address_snapshot' => [
                'label' => 'Home',
                'recipient_name' => fake()->name(),
                'phone' => '08'.fake()->numerify('##########'),
                'address_line' => fake()->streetAddress(),
                'city' => 'Jakarta Selatan',
                'province' => 'DKI Jakarta',
                'postal_code' => '12730',
            ],
            'notes' => null,
            'placed_at' => now(),
            'delivered_at' => null,
            'cancelled_at' => null,
        ];
    }

    public function delivered(): static
    {
        return $this->state(fn (array $attributes): array => [
            'status' => OrderStatus::Delivered,
            'delivered_at' => now()->subDay(),
        ]);
    }
}
