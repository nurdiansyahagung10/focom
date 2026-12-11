<?php

use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('public storefront pages render successfully', function (): void {
    $this->get(route('home'))
        ->assertOk()
        ->assertSee('Fresh Fruits, Delivered to Your Door.');

    $this->get(route('about'))
        ->assertOk()
        ->assertSee('FreshMart');
});

test('guests can register as a customer and cannot escalate role', function (): void {
    $response = $this->post(route('register.store'), [
        'name' => 'Rina Putri',
        'email' => 'rina@example.com',
        'phone' => '081234567890',
        'password' => 'password123',
        'password_confirmation' => 'password123',
        'role' => UserRole::Admin->value,
    ]);

    $response->assertRedirect(route('home'));
    $this->assertAuthenticated();

    $user = User::query()->where('email', 'rina@example.com')->firstOrFail();
    expect($user->role)->toBe(UserRole::Customer);
    expect($user->is_active)->toBeTrue();
});

test('customer login redirects to storefront home', function (): void {
    $customer = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $customer->email,
        'password' => 'password',
    ])->assertRedirect(route('home'));

    $this->assertAuthenticatedAs($customer);
});

test('admin login redirects to admin dashboard', function (): void {
    $admin = User::factory()->admin()->create();

    $this->post(route('login.store'), [
        'email' => $admin->email,
        'password' => 'password',
    ])->assertRedirect(route('admin.dashboard'));

    $this->assertAuthenticatedAs($admin);
});

test('invalid credentials fail login', function (): void {
    $customer = User::factory()->create();

    $this->post(route('login.store'), [
        'email' => $customer->email,
        'password' => 'wrong-password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('inactive users cannot log in and are logged out on web requests', function (): void {
    $inactive = User::factory()->inactive()->create();

    $this->post(route('login.store'), [
        'email' => $inactive->email,
        'password' => 'password',
    ])->assertSessionHasErrors('email');

    $this->assertGuest();

    $this->actingAs($inactive)
        ->get(route('profile.edit'))
        ->assertRedirect(route('login'))
        ->assertSessionHasErrors('email');

    $this->assertGuest();
});

test('authenticated users can log out', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->post(route('logout'))
        ->assertRedirect(route('home'));

    $this->assertGuest();
});
