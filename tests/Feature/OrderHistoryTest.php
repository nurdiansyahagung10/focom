<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\User;

test('customer can view their order history and order details but cannot access another customers order', function (): void {
    $owner = User::factory()->create();
    $other = User::factory()->create();
    $order = Order::factory()->for($owner)->create();
    Payment::factory()->for($order)->create();

    $this->actingAs($owner)
        ->get(route('orders.index'))
        ->assertOk()
        ->assertSee($order->order_number);

    $this->actingAs($owner)
        ->get(route('orders.show', $order))
        ->assertOk()
        ->assertSee($order->order_number);

    $this->actingAs($other)
        ->get(route('orders.show', $order))
        ->assertForbidden();
});

test('customer can cancel a pending order and product stock is restored', function (): void {
    $customer = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10, 'sold_count' => 8]);
    $order = Order::factory()->for($customer)->create(['status' => OrderStatus::Pending]);
    OrderItem::factory()->for($order)->for($product)->create(['quantity' => 3]);
    Payment::factory()->for($order)->create(['status' => PaymentStatus::Pending]);

    $this->actingAs($customer)
        ->post(route('orders.cancel', $order))
        ->assertRedirect(route('orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled);
    expect($order->fresh()->payment->status)->toBe(PaymentStatus::Failed);
    expect($product->fresh()->stock)->toBe(13);
    expect($product->fresh()->sold_count)->toBe(5);
});

test('customer cannot cancel an already shipped or delivered order', function (): void {
    $customer = User::factory()->create();
    $shipped = Order::factory()->for($customer)->create(['status' => OrderStatus::Shipped]);

    $this->actingAs($customer)
        ->post(route('orders.cancel', $shipped))
        ->assertForbidden();

    expect($shipped->fresh()->status)->toBe(OrderStatus::Shipped);
});
