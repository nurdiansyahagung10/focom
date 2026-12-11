<?php

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ShippingMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;

test('guest can manage session cart and items merge into database cart on login', function (): void {
    $product = Product::factory()->create(['price' => 30000, 'stock' => 10]);
    $customer = User::factory()->create();

    $this->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 2,
    ])->assertRedirect();

    $this->get(route('cart.index'))
        ->assertOk()
        ->assertSee($product->name);

    // Login merges session cart into DB cart
    $this->post(route('login.store'), [
        'email' => $customer->email,
        'password' => 'password',
    ])->assertRedirect(route('home'));

    $this->assertDatabaseHas('cart_items', [
        'product_id' => $product->id,
        'quantity' => 2,
    ]);
});

test('adding more than available stock to cart is rejected', function (): void {
    $product = Product::factory()->create(['stock' => 3]);
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 5,
        ])
        ->assertSessionHasErrors('quantity');
});

test('checkout creates order, payment, price and address snapshots, decrements stock, and clears cart', function (): void {
    $customer = User::factory()->create();
    $address = UserAddress::factory()->for($customer)->default()->create([
        'recipient_name' => 'Siti Rahma',
        'city' => 'Jakarta Selatan',
    ]);
    $product = Product::factory()->create([
        'name' => 'Harumanis Mango',
        'price' => 40000,
        'stock' => 10,
        'sold_count' => 5,
    ]);

    $this->actingAs($customer)
        ->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 2,
        ]);

    $this->actingAs($customer)
        ->post(route('checkout.store'), [
            'address_id' => $address->id,
            'shipping_method' => ShippingMethod::SameDay->value,
            'payment_method' => PaymentMethod::SimulatedTransfer->value,
            'notes' => 'Choose ripe mangoes please.',
        ])
        ->assertRedirect();

    $order = Order::query()->where('user_id', $customer->id)->firstOrFail();

    expect($order->status)->toBe(OrderStatus::Confirmed);
    expect($order->subtotal)->toBe(80000);
    expect($order->shipping_cost)->toBe(ShippingMethod::SameDay->cost());
    expect($order->total)->toBe(80000 + ShippingMethod::SameDay->cost());
    expect($order->shipping_address_snapshot['city'])->toBe('Jakarta Selatan');

    expect($order->payment->status)->toBe(PaymentStatus::Paid);
    expect($order->payment->gateway_reference)->not->toBeNull();

    // Stock decremented & sold_count incremented
    $product->refresh();
    expect($product->stock)->toBe(8);
    expect($product->sold_count)->toBe(7);

    // Cart cleared
    expect($customer->cart->items()->count())->toBe(0);

    // Price snapshot remains immutable even if product price changes later
    $product->update(['price' => 55000]);
    expect($order->items()->first()->unit_price)->toBe(40000);
});

test('checkout fails cleanly when stock drops below cart quantity', function (): void {
    $customer = User::factory()->create();
    $address = UserAddress::factory()->for($customer)->default()->create();
    $product = Product::factory()->create(['stock' => 5]);

    $this->actingAs($customer)
        ->post(route('cart.store'), [
            'product_id' => $product->id,
            'quantity' => 4,
        ]);

    // Simulate concurrent stock reduction
    $product->update(['stock' => 2]);

    $this->actingAs($customer)
        ->post(route('checkout.store'), [
            'address_id' => $address->id,
            'shipping_method' => ShippingMethod::Regular->value,
            'payment_method' => PaymentMethod::CashOnDelivery->value,
        ])
        ->assertSessionHasErrors('cart');

    expect(Order::query()->count())->toBe(0);
    expect($product->fresh()->stock)->toBe(2);
});
