<?php

use App\Models\Product;
use App\Models\Review;
use Database\Seeders\CategorySeeder;
use Database\Seeders\ProductSeeder;
use Database\Seeders\ZmBuahReviewSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

test('zm buah review seeder seeds all 50 text reviews idempotently as google maps source', function (): void {
    $this->seed([
        CategorySeeder::class,
        ProductSeeder::class,
        ZmBuahReviewSeeder::class,
    ]);

    expect(Review::query()->where('source', 'google_maps')->count())->toBe(50);

    // Re-running the seeder should not create duplicate reviews.
    $this->seed(ZmBuahReviewSeeder::class);

    expect(Review::query()->where('source', 'google_maps')->count())->toBe(50);

    $mangoProduct = Product::query()->where('slug', 'harumanis-mango')->firstOrFail();
    $mangoReview = Review::query()
        ->where('source', 'google_maps')
        ->where('original_review_text', 'like', '%jika mangga kurang manis%')
        ->first();

    expect($mangoReview)->not->toBeNull()
        ->and($mangoReview->product_id)->toBe($mangoProduct->id)
        ->and($mangoReview->order_id)->toBeNull()
        ->and($mangoReview->is_visible)->toBeFalse()
        ->and($mangoReview->user->name)->toBe('Urip Sucipto');

    $grapeProduct = Product::query()->where('slug', 'autumn-crisp-seedless-grapes')->firstOrFail();
    $grapeReview = Review::query()
        ->where('source', 'google_maps')
        ->where('original_review_text', 'like', '%buah anggurnya seger banget%')
        ->first();

    expect($grapeReview)->not->toBeNull()
        ->and($grapeReview->product_id)->toBe($grapeProduct->id)
        ->and($grapeReview->user->name)->toBe('burhan sidqi');
});
