<?php

namespace Database\Factories;

use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Payment;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Payment>
 */
class PaymentFactory extends Factory
{
    /**
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'order_id' => Order::factory(),
            'method' => PaymentMethod::CashOnDelivery,
            'status' => PaymentStatus::Pending,
            'amount' => fake()->numberBetween(50, 250) * 1000,
            'gateway_name' => 'cod',
            'gateway_reference' => null,
            'gateway_payload' => null,
            'paid_at' => null,
        ];
    }

    public function paid(): static
    {
        return $this->state(fn (array $attributes): array => [
            'method' => PaymentMethod::SimulatedTransfer,
            'status' => PaymentStatus::Paid,
            'gateway_name' => 'simulated',
            'paid_at' => now(),
        ]);
    }
}
