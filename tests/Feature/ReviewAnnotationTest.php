<?php

use App\Enums\SentimentLabel;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewAnnotation;
use App\Models\User;
use Illuminate\Http\UploadedFile;

test('customers cannot access manual sentiment annotation or labeled csv export', function (): void {
    $customer = User::factory()->create();
    $review = Review::factory()->create();

    $this->actingAs($customer)->get(route('admin.sentiment.annotations.index'))->assertForbidden();
    $this->actingAs($customer)->post(route('admin.sentiment.annotations.store', $review), [
        'sentiment_label' => SentimentLabel::Positive->value,
    ])->assertForbidden();
    $this->actingAs($customer)->get(route('admin.sentiment.export-labeled'))->assertForbidden();
});

test('admin can annotate reviews, update labels, and clear annotations without mutating original_review_text', function (): void {
    $admin = User::factory()->admin()->create();
    $review = Review::factory()->create([
        'rating' => 4,
        'original_review_text' => 'Buahnya manis tapi pengiriman agak lama dan dus sedikit penyok.',
        'review_text' => 'Buahnya manis tapi pengiriman agak lama dan dus sedikit penyok.',
    ]);

    // Appears in unannotated queue initially
    $this->actingAs($admin)
        ->get(route('admin.sentiment.annotations.index', ['status' => 'unannotated']))
        ->assertOk()
        ->assertSee($review->original_review_text);

    // Annotate as negative despite 4-star rating (independent of stars)
    $this->actingAs($admin)
        ->post(route('admin.sentiment.annotations.store', $review), [
            'sentiment_label' => SentimentLabel::Negative->value,
            'notes' => 'Contains shipping and packaging complaint.',
        ])
        ->assertRedirect();

    $annotation = ReviewAnnotation::query()->firstOrFail();
    expect($annotation->review_id)->toBe($review->id);
    expect($annotation->annotator_id)->toBe($admin->id);
    expect($annotation->sentiment_label)->toBe(SentimentLabel::Negative);
    expect($annotation->notes)->toBe('Contains shipping and packaging complaint.');
    expect($review->fresh()->original_review_text)->toBe('Buahnya manis tapi pengiriman agak lama dan dus sedikit penyok.');

    // Moves out of unannotated queue and appears in annotated tab
    $this->actingAs($admin)
        ->get(route('admin.sentiment.annotations.index', ['status' => 'unannotated']))
        ->assertOk()
        ->assertDontSee($review->original_review_text);

    $this->actingAs($admin)
        ->get(route('admin.sentiment.annotations.index', ['status' => 'annotated']))
        ->assertOk()
        ->assertSee($review->original_review_text);

    // Clear annotation
    $this->actingAs($admin)
        ->delete(route('admin.sentiment.annotations.destroy', $review))
        ->assertRedirect();

    expect(ReviewAnnotation::query()->count())->toBe(0);
});

test('multiple annotators can independently label the same review and export labeled CSV', function (): void {
    $annotatorA = User::factory()->admin()->create();
    $annotatorB = User::factory()->admin()->create();
    $labeledReview = Review::factory()->create([
        'original_review_text' => 'Mangga harum manis segar sekali dan pengiriman cepat.',
    ]);
    $unlabeledReview = Review::factory()->create([
        'original_review_text' => 'Ulasan ini belum diberi label oleh siapapun.',
    ]);

    $this->actingAs($annotatorA)->post(route('admin.sentiment.annotations.store', $labeledReview), [
        'sentiment_label' => SentimentLabel::Positive->value,
    ]);

    $this->actingAs($annotatorB)->post(route('admin.sentiment.annotations.store', $labeledReview), [
        'sentiment_label' => SentimentLabel::Positive->value,
    ]);

    expect($labeledReview->annotations()->count())->toBe(2);

    $response = $this->actingAs($annotatorA)
        ->get(route('admin.sentiment.export-labeled'))
        ->assertOk();

    $csv = $response->streamedContent();
    expect($response->headers->get('content-type'))->toContain('text/csv');
    expect($csv)->toContain('annotated_sentiment_label');
    expect($csv)->toContain('Mangga harum manis segar sekali dan pengiriman cepat.');
    expect($csv)->toContain('unanimous');
    expect($csv)->not->toContain($unlabeledReview->original_review_text);
});

test('admin can import reviews from csv with optional sentiment labels and skip duplicates', function (): void {
    $admin = User::factory()->admin()->create();
    $mango = Product::factory()->create(['slug' => 'harumanis-mango']);
    $fallback = Product::factory()->create(['slug' => 'sweet-fuji-apples']);

    $csvContent = implode("\n", [
        'product_slug,rating,review_text,sentiment_label',
        'harumanis-mango,5,"Mangga sangat manis dan segar sekali sampai tujuan.",positive',
        'unknown-slug,2,"Pengiriman agak terlambat dan ada buah yang memar.",negative',
        'harumanis-mango,4,"Buah segar dan rasanya enak, cocok untuk jus.",',
        'harumanis-mango,5,"ok",positive', // too short -> skipped
    ]);

    $file = UploadedFile::fake()->createWithContent('reviews.csv', $csvContent);

    $this->actingAs($admin)
        ->post(route('admin.sentiment.import'), [
            'csv_file' => $file,
            'default_product_id' => $fallback->id,
            'make_visible' => false,
        ])
        ->assertRedirect(route('admin.sentiment.annotations.index', ['status' => 'unannotated']))
        ->assertSessionHas('success');

    expect(Review::query()->where('source', 'csv_import')->count())->toBe(3);
    expect(Review::query()->where('product_id', $mango->id)->count())->toBe(2);
    expect(Review::query()->where('product_id', $fallback->id)->count())->toBe(1);
    expect(Review::query()->where('source', 'csv_import')->where('is_visible', false)->count())->toBe(3);
    expect(ReviewAnnotation::query()->count())->toBe(2);

    // Re-importing the exact same CSV skips all duplicates
    $duplicateFile = UploadedFile::fake()->createWithContent('reviews.csv', $csvContent);
    $this->actingAs($admin)
        ->post(route('admin.sentiment.import'), [
            'csv_file' => $duplicateFile,
            'default_product_id' => $fallback->id,
        ])
        ->assertRedirect();

    expect(Review::query()->where('source', 'csv_import')->count())->toBe(3);
});

test('admin can download csv import template and customers are forbidden', function (): void {
    $admin = User::factory()->admin()->create();
    $customer = User::factory()->create();

    $this->actingAs($customer)->get(route('admin.sentiment.import-template'))->assertForbidden();

    $response = $this->actingAs($admin)
        ->get(route('admin.sentiment.import-template'))
        ->assertOk();

    expect($response->headers->get('content-type'))->toContain('text/csv');
    expect($response->streamedContent())->toContain('product_slug,rating,review_text,sentiment_label');
});
