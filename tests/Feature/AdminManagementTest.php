<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Payment;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;

test('admin dashboard renders KPIs, charts, best sellers, and recent transactions', function (): void {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->delivered()->create(['total' => 120000]);
    Payment::factory()->for($order)->paid()->create(['amount' => 120000]);

    $this->actingAs($admin)
        ->get(route('admin.dashboard'))
        ->assertOk()
        ->assertSee('Monthly Sales Revenue')
        ->assertSee('Order Trends')
        ->assertSee($order->order_number);
});

test('admin can update order status to delivered and mark COD payment as paid', function (): void {
    $admin = User::factory()->admin()->create();
    $order = Order::factory()->create(['status' => OrderStatus::Shipped]);
    Payment::factory()->for($order)->create([
        'method' => PaymentMethod::CashOnDelivery,
        'status' => PaymentStatus::Pending,
    ]);

    $this->actingAs($admin)
        ->patch(route('admin.orders.status.update', $order), [
            'status' => OrderStatus::Delivered->value,
        ])
        ->assertRedirect(route('admin.orders.show', $order));

    $order->refresh();
    expect($order->status)->toBe(OrderStatus::Delivered);
    expect($order->delivered_at)->not->toBeNull();
    expect($order->payment->status)->toBe(PaymentStatus::Paid);
});

test('admin cancelling an order restores product stock', function (): void {
    $admin = User::factory()->admin()->create();
    $product = Product::factory()->create(['stock' => 5, 'sold_count' => 10]);
    $order = Order::factory()->create(['status' => OrderStatus::Processing]);
    OrderItem::factory()->for($order)->for($product)->create(['quantity' => 2]);
    Payment::factory()->for($order)->paid()->create();

    $this->actingAs($admin)
        ->patch(route('admin.orders.status.update', $order), [
            'status' => OrderStatus::Cancelled->value,
        ])
        ->assertRedirect(route('admin.orders.show', $order));

    expect($order->fresh()->status)->toBe(OrderStatus::Cancelled);
    expect($order->fresh()->payment->status)->toBe(PaymentStatus::Refunded);
    expect($product->fresh()->stock)->toBe(7);
});

test('admin can view customers and toggle account active status', function (): void {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create(['is_active' => true]);

    $this->actingAs($admin)
        ->get(route('admin.customers.index'))
        ->assertOk()
        ->assertSee($customer->name);

    $this->actingAs($admin)
        ->patch(route('admin.customers.toggle-status', $customer))
        ->assertRedirect();

    expect($customer->fresh()->is_active)->toBeFalse();
});

test('admin can filter and moderate reviews without mutating original_review_text', function (): void {
    $admin = User::factory()->admin()->create();
    $review = Review::factory()->create([
        'original_review_text' => 'Buah segar dan manis asli untuk dataset ML.',
        'review_text' => 'Buah segar dan manis asli untuk dataset ML.',
        'is_visible' => true,
    ]);

    $this->actingAs($admin)
        ->get(route('admin.reviews.index', ['rating' => $review->rating]))
        ->assertOk()
        ->assertSee($review->product->name);

    $this->actingAs($admin)
        ->patch(route('admin.reviews.moderate', $review), [
            'is_visible' => false,
            'moderation_note' => 'Hidden for spam check.',
        ])
        ->assertRedirect(route('admin.reviews.show', $review));

    $review->refresh();
    expect($review->is_visible)->toBeFalse();
    expect($review->moderation_note)->toBe('Hidden for spam check.');
    expect($review->original_review_text)->toBe('Buah segar dan manis asli untuk dataset ML.');
});

test('admin can access AI sentiment readiness dashboard and export CSV dataset', function (): void {
    $admin = User::factory()->admin()->create();
    Review::factory()->create([
        'original_review_text' => 'Mangga harum manis sekali dan segar.',
    ]);

    $this->actingAs($admin)
        ->get(route('admin.sentiment.index'))
        ->assertOk()
        ->assertSee('Customer Sentiment Analysis Dashboard');

    $response = $this->actingAs($admin)
        ->get(route('admin.sentiment.export'))
        ->assertOk();

    expect($response->headers->get('content-type'))->toContain('text/csv');
    expect($response->streamedContent())->toContain('original_review_text');
    expect($response->streamedContent())->toContain('Mangga harum manis sekali dan segar.');
});
