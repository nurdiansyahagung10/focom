<?php

use App\Enums\PaymentMethod;
use App\Enums\ShippingMethod;
use App\Enums\UserRole;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\User;
use App\Models\UserAddress;

test('all admin routes reject guests and non-admin customers', function (string $routeName): void {
    $customer = User::factory()->create();

    $this->get(route($routeName))->assertRedirect(route('login'));
    $this->actingAs($customer)->get(route($routeName))->assertForbidden();
})->with([
    'admin.dashboard',
    'admin.categories.index',
    'admin.products.index',
    'admin.orders.index',
    'admin.customers.index',
    'admin.reviews.index',
    'admin.sentiment.index',
    'admin.sentiment.export',
]);

test('customer cannot escalate role or deactivate self via profile update', function (): void {
    $customer = User::factory()->create();

    $this->actingAs($customer)
        ->put(route('profile.update'), [
            'name' => 'Normal Shopper',
            'email' => $customer->email,
            'role' => UserRole::Admin->value,
            'is_active' => false,
        ])
        ->assertRedirect(route('profile.edit'));

    $customer->refresh();
    expect($customer->role)->toBe(UserRole::Customer);
    expect($customer->is_active)->toBeTrue();
});

test('customer cannot checkout using another users saved address', function (): void {
    $victim = User::factory()->create();
    $victimAddress = UserAddress::factory()->for($victim)->default()->create();
    $attacker = User::factory()->create();
    $product = Product::factory()->create(['stock' => 10]);

    $this->actingAs($attacker)->post(route('cart.store'), [
        'product_id' => $product->id,
        'quantity' => 1,
    ]);

    $this->actingAs($attacker)
        ->post(route('checkout.store'), [
            'address_id' => $victimAddress->id,
            'shipping_method' => ShippingMethod::Regular->value,
            'payment_method' => PaymentMethod::CashOnDelivery->value,
        ])
        ->assertSessionHasErrors('address_id');

    expect(Order::query()->count())->toBe(0);
});

test('customer cannot submit a review against another customers delivered order', function (): void {
    $victim = User::factory()->create();
    $attacker = User::factory()->create();
    $product = Product::factory()->create();
    $deliveredOrder = Order::factory()->for($victim)->delivered()->create();
    OrderItem::factory()->for($deliveredOrder)->for($product)->create();

    $this->actingAs($attacker)
        ->post(route('reviews.store', $product), [
            'order_id' => $deliveredOrder->id,
            'rating' => 1,
            'review_text' => 'Fake review submitted using someone elses order id.',
        ])
        ->assertSessionHasErrors('order_id');
});

test('admin cannot manage or deactivate another admin via customer management routes', function (): void {
    $admin = User::factory()->admin()->create();
    $otherAdmin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->get(route('admin.customers.show', $otherAdmin))
        ->assertNotFound();

    $this->actingAs($admin)
        ->patch(route('admin.customers.toggle-status', $otherAdmin))
        ->assertNotFound();

    expect($otherAdmin->fresh()->is_active)->toBeTrue();
});
