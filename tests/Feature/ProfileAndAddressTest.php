<?php

use App\Models\User;
use App\Models\UserAddress;
use App\Support\Currency;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;

uses(RefreshDatabase::class);

test('customer can update profile details and password', function (): void {
    $user = User::factory()->create();

    $this->actingAs($user)
        ->put(route('profile.update'), [
            'name' => 'Updated Name',
            'email' => 'updated@example.com',
            'phone' => '081999888777',
        ])
        ->assertRedirect(route('profile.edit'));

    $user->refresh();
    expect($user->name)->toBe('Updated Name');
    expect($user->email)->toBe('updated@example.com');
    expect($user->phone)->toBe('081999888777');

    $this->actingAs($user)
        ->put(route('profile.password.update'), [
            'current_password' => 'password',
            'password' => 'new-secure-password',
            'password_confirmation' => 'new-secure-password',
        ])
        ->assertRedirect(route('profile.edit'));

    expect(Hash::check('new-secure-password', $user->fresh()->password))->toBeTrue();
});

test('customer can manage shipping addresses and default selection', function (): void {
    $user = User::factory()->create();

    // First address automatically becomes default
    $this->actingAs($user)
        ->post(route('profile.addresses.store'), [
            'label' => 'Home',
            'recipient_name' => 'Siti Rahma',
            'phone' => '081234567890',
            'address_line' => 'Jl. Sudirman No. 1',
            'city' => 'Jakarta Selatan',
            'province' => 'DKI Jakarta',
            'postal_code' => '12190',
        ])
        ->assertRedirect(route('profile.edit'));

    $first = $user->addresses()->firstOrFail();
    expect($first->is_default)->toBeTrue();

    // Second address marked default clears first
    $this->actingAs($user)
        ->post(route('profile.addresses.store'), [
            'label' => 'Office',
            'recipient_name' => 'Siti Rahma',
            'phone' => '081234567890',
            'address_line' => 'Jl. Thamrin No. 10',
            'city' => 'Jakarta Pusat',
            'province' => 'DKI Jakarta',
            'postal_code' => '10350',
            'is_default' => true,
        ])
        ->assertRedirect(route('profile.edit'));

    $second = $user->addresses()->where('label', 'Office')->firstOrFail();
    expect($first->fresh()->is_default)->toBeFalse();
    expect($second->is_default)->toBeTrue();

    // Deleting current default promotes remaining address
    $this->actingAs($user)
        ->delete(route('profile.addresses.destroy', $second))
        ->assertRedirect(route('profile.edit'));

    expect($first->fresh()->is_default)->toBeTrue();
});

test('customer cannot modify or delete another users shipping address', function (): void {
    $owner = User::factory()->create();
    $intruder = User::factory()->create();
    $address = UserAddress::factory()->for($owner)->default()->create();

    $this->actingAs($intruder)
        ->patch(route('profile.addresses.default', $address))
        ->assertForbidden();

    $this->actingAs($intruder)
        ->delete(route('profile.addresses.destroy', $address))
        ->assertForbidden();

    $this->assertDatabaseHas('user_addresses', ['id' => $address->id]);
});

test('currency helper formats Indonesian Rupiah properly', function (): void {
    expect(Currency::formatIdr(0))->toBe('Rp 0');
    expect(Currency::formatIdr(38000))->toBe('Rp 38.000');
    expect(Currency::formatIdr(1250500))->toBe('Rp 1.250.500');
    expect(Currency::formatIdr(-15000))->toBe('-Rp 15.000');
});
