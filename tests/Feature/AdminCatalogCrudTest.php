<?php

use App\Enums\ProductUnit;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;

uses(RefreshDatabase::class);

test('customers cannot access admin product or category routes', function (): void {
    $customer = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.categories.index'))->assertForbidden();
    $this->actingAs($customer)->get(route('admin.products.index'))->assertForbidden();
});

test('admin can create, update, and delete empty categories but cannot delete non-empty categories', function (): void {
    $admin = User::factory()->admin()->create();

    $this->actingAs($admin)
        ->post(route('admin.categories.store'), [
            'name' => 'Exotic Harvest',
            'description' => 'Rare tropical fruits.',
            'sort_order' => 6,
            'is_active' => true,
        ])
        ->assertRedirect(route('admin.categories.index'));

    $category = Category::query()->where('name', 'Exotic Harvest')->firstOrFail();

    $this->actingAs($admin)
        ->put(route('admin.categories.update', $category), [
            'name' => 'Exotic Fruits',
            'slug' => $category->slug,
            'sort_order' => 7,
            'is_active' => true,
        ])
        ->assertRedirect(route('admin.categories.index'));

    expect($category->fresh()->name)->toBe('Exotic Fruits');

    // Attach a product — deletion should be blocked
    $product = Product::factory()->for($category)->create();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('error');

    $this->assertDatabaseHas('categories', ['id' => $category->id]);

    // Remove product — now category can be deleted
    $product->forceDelete();

    $this->actingAs($admin)
        ->delete(route('admin.categories.destroy', $category))
        ->assertRedirect(route('admin.categories.index'))
        ->assertSessionHas('success');

    $this->assertDatabaseMissing('categories', ['id' => $category->id]);
});

test('admin can create product with uploaded image, update it, and delete it', function (): void {
    Storage::fake('public');

    $admin = User::factory()->admin()->create();
    $category = Category::factory()->create();

    $this->actingAs($admin)
        ->post(route('admin.products.store'), [
            'category_id' => $category->id,
            'name' => 'Sweet Honey Mango',
            'sku' => 'FM-TEST-001',
            'short_description' => 'Fresh sweet mango.',
            'description' => 'Picked fresh from Probolinggo.',
            'price' => 42000,
            'unit' => ProductUnit::Kg->value,
            'unit_weight_grams' => 1000,
            'stock' => 25,
            'low_stock_threshold' => 5,
            'is_featured' => true,
            'is_active' => true,
            'spec_origin' => 'Probolinggo',
            'images' => [UploadedFile::fake()->image('mango.jpg', 600, 600)],
        ])
        ->assertRedirect(route('admin.products.index'));

    $product = Product::query()->where('sku', 'FM-TEST-001')->firstOrFail();
    expect($product->seller_id)->toBe($admin->id);
    expect($product->specifications)->toMatchArray(['Origin' => 'Probolinggo']);
    expect($product->images)->toHaveCount(1);
    Storage::disk('public')->assertExists($product->images->first()->image_path);

    // Update stock & price
    $this->actingAs($admin)
        ->put(route('admin.products.update', $product), [
            'category_id' => $category->id,
            'name' => 'Sweet Honey Mango Grade A',
            'sku' => 'FM-TEST-001',
            'description' => 'Updated description.',
            'price' => 45000,
            'unit' => ProductUnit::Kg->value,
            'stock' => 4,
            'low_stock_threshold' => 10,
            'is_active' => true,
        ])
        ->assertRedirect(route('admin.products.edit', $product));

    expect($product->fresh()->price)->toBe(45000);
    expect($product->fresh()->isLowStock())->toBeTrue();

    // Soft delete product
    $this->actingAs($admin)
        ->delete(route('admin.products.destroy', $product))
        ->assertRedirect(route('admin.products.index'));

    $this->assertSoftDeleted('products', ['id' => $product->id]);
});
