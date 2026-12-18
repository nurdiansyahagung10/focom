<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\ValidationException;
use Throwable;

class ReviewService
{
    /**
     * Find the latest delivered order where the user bought this product and has not yet reviewed it.
     */
    public function eligibleOrderForProduct(User $user, Product $product): ?Order
    {
        return Order::query()
            ->where('user_id', $user->id)
            ->where('status', OrderStatus::Delivered)
            ->whereHas('items', fn ($query) => $query->where('product_id', $product->id))
            ->whereDoesntHave('reviews', fn ($query) => $query
                ->where('user_id', $user->id)
                ->where('product_id', $product->id))
            ->latest('delivered_at')
            ->first();
    }

    /**
     * Get all delivered order items awaiting a review from this customer.
     *
     * @return Collection<int, array{order: Order, product: Product}>
     */
    public function pendingReviewItems(User $user): Collection
    {
        $deliveredOrders = Order::query()
            ->where('user_id', $user->id)
            ->where('status', OrderStatus::Delivered)
            ->with(['items.product.images', 'reviews'])
            ->latest('delivered_at')
            ->get();

        $pending = collect();

        foreach ($deliveredOrders as $order) {
            $reviewedProductIds = $order->reviews->pluck('product_id')->all();

            foreach ($order->items as $item) {
                if ($item->product !== null && ! in_array($item->product_id, $reviewedProductIds, true)) {
                    $pending->push([
                        'order' => $order,
                        'product' => $item->product,
                    ]);
                }
            }
        }

        return $pending;
    }

    /**
     * Submit a verified-purchase review, preserving original_review_text immutably for ML research.
     *
     * @throws ValidationException
     */
    public function submit(User $user, Order $order, Product $product, int $rating, string $reviewText): Review
    {
        if ($order->user_id !== $user->id || $order->status !== OrderStatus::Delivered) {
            throw ValidationException::withMessages([
                'order_id' => 'Only customers with a delivered purchase can submit a review.',
            ]);
        }

        $purchasedProduct = $order->items()
            ->where('product_id', $product->id)
            ->exists();

        if (! $purchasedProduct) {
            throw ValidationException::withMessages([
                'product_id' => 'This product was not part of the selected delivered order.',
            ]);
        }

        $alreadyReviewed = Review::query()
            ->where('user_id', $user->id)
            ->where('product_id', $product->id)
            ->where('order_id', $order->id)
            ->exists();

        if ($alreadyReviewed) {
            throw ValidationException::withMessages([
                'review_text' => 'You have already submitted a review for this purchase.',
            ]);
        }

        $cleanText = trim($reviewText);

        return Review::query()->create([
            'user_id' => $user->id,
            'product_id' => $product->id,
            'order_id' => $order->id,
            'rating' => $rating,
            'original_review_text' => $cleanText,
            'review_text' => $cleanText,
            'is_edited' => false,
            'is_visible' => true,
        ]);
    }

    /**
     * Submit a general store review, preserving original_review_text immutably for ML research.
     */
    public function submitStoreReview(User $user, int $rating, string $reviewText): Review
    {
        $cleanText = trim($reviewText);

        $review = Review::query()->create([
            'user_id' => $user->id,
            'product_id' => null,
            'order_id' => null,
            'source' => 'store_review',
            'rating' => $rating,
            'original_review_text' => $cleanText,
            'review_text' => $cleanText,
            'is_edited' => false,
            'is_visible' => true,
        ]);

        try {
            app(SentimentAnalysisService::class)->predictAndStore($review);
        } catch (Throwable $exception) {
            Log::info('Deferred sentiment prediction for store review.', [
                'review_id' => $review->id,
                'reason' => $exception->getMessage(),
            ]);
        }

        return $review;
    }

    /**
     * Compute average rating and total count for all visible reviews across the store.
     *
     * @return array{average: float, total: int}
     */
    public function storeRatingSummary(): array
    {
        $aggregate = Review::query()
            ->visible()
            ->selectRaw('COUNT(*) as total_count, AVG(rating) as avg_rating')
            ->first();

        $total = (int) ($aggregate->total_count ?? 0);

        return [
            'average' => $total > 0 ? round((float) $aggregate->avg_rating, 1) : 0.0,
            'total' => $total,
        ];
    }

    /**
     * Compute full store review analytics: rating summary, 5-to-1 distribution, and overall sentiment breakdown.
     *
     * @return array{
     *     average: float,
     *     total: int,
     *     satisfaction_rate: int,
     *     distribution: array<int, array{count: int, percentage: int}>,
     *     sentiment: array{
     *         positive: array{count: int, percentage: int},
     *         neutral: array{count: int, percentage: int},
     *         negative: array{count: int, percentage: int}
     *     }
     * }
     */
    public function storeAnalytics(): array
    {
        $reviews = Review::query()
            ->visible()
            ->with(['sentiments' => fn ($query) => $query->latest('id')])
            ->get(['id', 'rating']);

        $total = $reviews->count();
        $ratingCounts = [5 => 0, 4 => 0, 3 => 0, 2 => 0, 1 => 0];
        $sentimentCounts = ['positive' => 0, 'neutral' => 0, 'negative' => 0];
        $weightedSum = 0;

        foreach ($reviews as $review) {
            $star = max(1, min(5, (int) $review->rating));
            $ratingCounts[$star]++;
            $weightedSum += $star;

            $mlSentiment = $review->sentiments->first()?->sentiment_label;
            $label = match (strtolower((string) ($mlSentiment instanceof \BackedEnum ? $mlSentiment->value : $mlSentiment))) {
                'positive' => 'positive',
                'neutral' => 'neutral',
                'negative' => 'negative',
                default => $star >= 4 ? 'positive' : ($star === 3 ? 'neutral' : 'negative'),
            };
            $sentimentCounts[$label]++;
        }

        $distribution = [];
        for ($star = 5; $star >= 1; $star--) {
            $count = $ratingCounts[$star];
            $distribution[$star] = [
                'count' => $count,
                'percentage' => $total > 0 ? (int) round(($count / $total) * 100) : 0,
            ];
        }

        $satisfiedCount = $ratingCounts[5] + $ratingCounts[4];

        return [
            'average' => $total > 0 ? round($weightedSum / $total, 1) : 0.0,
            'total' => $total,
            'satisfaction_rate' => $total > 0 ? (int) round(($satisfiedCount / $total) * 100) : 0,
            'distribution' => $distribution,
            'sentiment' => [
                'positive' => [
                    'count' => $sentimentCounts['positive'],
                    'percentage' => $total > 0 ? (int) round(($sentimentCounts['positive'] / $total) * 100) : 0,
                ],
                'neutral' => [
                    'count' => $sentimentCounts['neutral'],
                    'percentage' => $total > 0 ? (int) round(($sentimentCounts['neutral'] / $total) * 100) : 0,
                ],
                'negative' => [
                    'count' => $sentimentCounts['negative'],
                    'percentage' => $total > 0 ? (int) round(($sentimentCounts['negative'] / $total) * 100) : 0,
                ],
            ],
        ];
    }

    /**
     * Update a review's display text & rating within the edit window without mutating original_review_text.
     *
     * @throws ValidationException
     */
    public function update(Review $review, int $rating, string $reviewText): Review
    {
        if (! $review->canBeEdited()) {
            throw ValidationException::withMessages([
                'review_text' => 'Reviews can only be edited within '.Review::EDIT_WINDOW_DAYS.' days of submission.',
            ]);
        }

        // original_review_text is intentionally NEVER updated to protect ML dataset integrity.
        $review->update([
            'rating' => $rating,
            'review_text' => trim($reviewText),
            'is_edited' => true,
            'edited_at' => now(),
        ]);

        return $review->fresh();
    }

    /**
     * Compute average rating and 5-to-1 star distribution for visible reviews of a product.
     *
     * @return array{average: float, total: int, distribution: array<int, array{count: int, percentage: int}>}
     */
    public function productRatingSummary(Product $product): array
    {
        $rows = Review::query()
            ->visible()
            ->where('product_id', $product->id)
            ->selectRaw('rating, COUNT(*) as aggregate_count')
            ->groupBy('rating')
            ->pluck('aggregate_count', 'rating');

        $total = (int) $rows->sum();
        $weightedSum = 0;
        $distribution = [];

        for ($star = 5; $star >= 1; $star--) {
            $count = (int) ($rows[$star] ?? 0);
            $weightedSum += $star * $count;
            $distribution[$star] = [
                'count' => $count,
                'percentage' => $total > 0 ? (int) round(($count / $total) * 100) : 0,
            ];
        }

        return [
            'average' => $total > 0 ? round($weightedSum / $total, 1) : 0.0,
            'total' => $total,
            'distribution' => $distribution,
        ];
    }
}
