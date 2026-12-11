<?php

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('shop catalog filters by search, category, price range, and hides inactive products', function (): void {
    $tropical = Category::factory()->create(['name' => 'Tropical', 'slug' => 'tropical']);
    $berries = Category::factory()->create(['name' => 'Berries', 'slug' => 'berries']);

    Product::factory()->for($tropical)->create(['name' => 'Sweet Harumanis Mango', 'price' => 38000, 'is_active' => true]);
    Product::factory()->for($berries)->create(['name' => 'Highland Strawberry', 'price' => 65000, 'is_active' => true]);
    Product::factory()->for($tropical)->create(['name' => 'Hidden Draft Fruit', 'price' => 25000, 'is_active' => false]);

    // Default catalog hides inactive
    $this->get(route('shop.index'))
        ->assertOk()
        ->assertSee('Sweet Harumanis Mango')
        ->assertSee('Highland Strawberry')
        ->assertDontSee('Hidden Draft Fruit');

    // Category filter
    $this->get(route('shop.index', ['category' => 'berries']))
        ->assertOk()
        ->assertSee('Highland Strawberry')
        ->assertDontSee('Sweet Harumanis Mango');

    // Search + Price filter
    $this->get(route('shop.index', ['search' => 'Mango', 'min_price' => 30000, 'max_price' => 45000]))
        ->assertOk()
        ->assertSee('Sweet Harumanis Mango')
        ->assertDontSee('Highland Strawberry');
});

test('shop catalog sorts products by price ascending and descending', function (): void {
    $category = Category::factory()->create();
    Product::factory()->for($category)->create(['name' => 'Budget Lime', 'price' => 15000]);
    Product::factory()->for($category)->create(['name' => 'Premium Melon', 'price' => 75000]);

    $this->get(route('shop.index', ['sort' => 'price_asc']))
        ->assertOk()
        ->assertSeeInOrder(['Budget Lime', 'Premium Melon']);

    $this->get(route('shop.index', ['sort' => 'price_desc']))
        ->assertOk()
        ->assertSeeInOrder(['Premium Melon', 'Budget Lime']);
});

test('categories page displays active categories and hides inactive ones', function (): void {
    Category::factory()->create(['name' => 'Tropical Fruits', 'is_active' => true]);
    Category::factory()->create(['name' => 'Hidden Category', 'is_active' => false]);

    $this->get(route('categories.index'))
        ->assertOk()
        ->assertSee('Tropical Fruits')
        ->assertDontSee('Hidden Category');
});

test('product detail page displays active product and returns 404 for inactive product', function (): void {
    $active = Product::factory()->create(['name' => 'Fresh Fuji Apple', 'is_active' => true]);
    $inactive = Product::factory()->create(['name' => 'Draft Pear', 'is_active' => false]);

    $this->get(route('products.show', $active))
        ->assertOk()
        ->assertSee('Fresh Fuji Apple');

    $this->get(route('products.show', $inactive))
        ->assertNotFound();
});

test('database seeder populates dummy sellers, buyers, categories, and 24 fruits', function (): void {
    $this->seed(DatabaseSeeder::class);

    $seller = User::query()->where('email', 'seller@freshmart.test')->firstOrFail();

    expect(User::query()->where('email', 'admin@freshmart.test')->exists())->toBeTrue();
    expect(User::query()->where('email', 'buyer@freshmart.test')->exists())->toBeTrue();
    expect(Category::query()->count())->toBe(5);
    expect(Product::query()->count())->toBe(24);
    expect($seller->products()->count())->toBe(24);
});
