<?php

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use App\Services\ReviewService;

test('customer with delivered purchase can submit a review and original_review_text is stored', function (): void {
    $customer = User::factory()->create();
    $product = Product::factory()->create();
    $order = Order::factory()->for($customer)->delivered()->create();
    OrderItem::factory()->for($order)->for($product)->create();

    $text = 'Mangga sangat manis, segar, dan pengiriman tepat waktu.';

    $this->actingAs($customer)
        ->post(route('reviews.store', $product), [
            'order_id' => $order->id,
            'rating' => 5,
            'review_text' => $text,
        ])
        ->assertRedirect();

    $review = Review::query()->firstOrFail();
    expect($review->rating)->toBe(5);
    expect($review->original_review_text)->toBe($text);
    expect($review->review_text)->toBe($text);
    expect($review->is_edited)->toBeFalse();

    // Duplicate review for the same order + product is rejected
    $this->actingAs($customer)
        ->post(route('reviews.store', $product), [
            'order_id' => $order->id,
            'rating' => 4,
            'review_text' => 'Trying to submit a duplicate review for the same order.',
        ])
        ->assertSessionHasErrors('review_text');
});

test('customer without a delivered order cannot submit a review', function (): void {
    $customer = User::factory()->create();
    $product = Product::factory()->create();
    $pendingOrder = Order::factory()->for($customer)->create(['status' => OrderStatus::Pending]);
    OrderItem::factory()->for($pendingOrder)->for($product)->create();

    $this->actingAs($customer)
        ->post(route('reviews.store', $product), [
            'order_id' => $pendingOrder->id,
            'rating' => 5,
            'review_text' => 'Trying to review before delivery completes.',
        ])
        ->assertSessionHasErrors('order_id');

    expect(Review::query()->count())->toBe(0);
});

test('editing a review updates display text while keeping original_review_text immutable for ML', function (): void {
    $customer = User::factory()->create();
    $otherUser = User::factory()->create();
    $review = Review::factory()->for($customer)->create([
        'rating' => 4,
        'original_review_text' => 'Teks asli pertama yang harus tetap terjaga untuk ML.',
        'review_text' => 'Teks asli pertama yang harus tetap terjaga untuk ML.',
    ]);

    // Another user cannot edit
    $this->actingAs($otherUser)
        ->put(route('reviews.update', $review), [
            'rating' => 1,
            'review_text' => 'Unauthorized edit attempt by another shopper.',
        ])
        ->assertForbidden();

    // Owner edits within 7-day window
    $this->actingAs($customer)
        ->put(route('reviews.update', $review), [
            'rating' => 5,
            'review_text' => 'Setelah dicoba lebih dingin ternyata makin manis sekali.',
        ])
        ->assertRedirect();

    $review->refresh();
    expect($review->rating)->toBe(5);
    expect($review->review_text)->toBe('Setelah dicoba lebih dingin ternyata makin manis sekali.');
    expect($review->original_review_text)->toBe('Teks asli pertama yang harus tetap terjaga untuk ML.');
    expect($review->is_edited)->toBeTrue();
    expect($review->edited_at)->not->toBeNull();
});

test('review cannot be edited after the 7-day edit window expires', function (): void {
    $customer = User::factory()->create();
    $oldReview = Review::factory()->for($customer)->create([
        'created_at' => now()->subDays(10),
    ]);

    $this->actingAs($customer)
        ->put(route('reviews.update', $oldReview), [
            'rating' => 3,
            'review_text' => 'Attempting to edit an old review past the policy window.',
        ])
        ->assertForbidden();
});

test('product rating summary calculates average and star distribution accurately', function (): void {
    $product = Product::factory()->create();

    Review::factory()->for($product)->create(['rating' => 5, 'is_visible' => true]);
    Review::factory()->for($product)->create(['rating' => 5, 'is_visible' => true]);
    Review::factory()->for($product)->create(['rating' => 2, 'is_visible' => true]);
    Review::factory()->for($product)->create(['rating' => 1, 'is_visible' => false]); // hidden by moderation

    $summary = app(ReviewService::class)->productRatingSummary($product);

    expect($summary['total'])->toBe(3);
    expect($summary['average'])->toBe(4.0);
    expect($summary['distribution'][5]['count'])->toBe(2);
    expect($summary['distribution'][2]['count'])->toBe(1);
    expect($summary['distribution'][1]['count'])->toBe(0);
});
