<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Http\Requests\Store\StoreReviewRequest;
use App\Http\Requests\Store\StoreShopReviewRequest;
use App\Http\Requests\Store\UpdateReviewRequest;
use App\Models\Order;
use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
    ) {}

    public function index(Request $request): View
    {
        $user = $request->user();

        $reviews = $user->reviews()
            ->with(['product.images', 'order'])
            ->latest('created_at')
            ->paginate(10);

        $pendingItems = $this->reviewService->pendingReviewItems($user);

        return view('store.reviews.index', [
            'reviews' => $reviews,
            'pendingItems' => $pendingItems,
        ]);
    }

    public function store(StoreReviewRequest $request, Product $product): RedirectResponse
    {
        $order = Order::query()->findOrFail($request->integer('order_id'));

        $this->reviewService->submit(
            user: $request->user(),
            order: $order,
            product: $product,
            rating: $request->integer('rating'),
            reviewText: $request->string('review_text')->toString(),
        );

        return back()->with('success', 'Thank you! Your verified review has been published.');
    }

    public function storeIndex(Request $request): View
    {
        $rating = $request->integer('rating');
        $sort = $request->string('sort', 'newest')->toString();

        $query = Review::query()
            ->visible()
            ->with(['user', 'sentiments' => fn ($q) => $q->latest('id')])
            ->when($rating >= 1 && $rating <= 5, fn ($q) => $q->where('rating', $rating));

        match ($sort) {
            'highest' => $query->orderByDesc('rating')->latest('created_at'),
            'lowest' => $query->orderBy('rating')->latest('created_at'),
            default => $query->latest('created_at'),
        };

        return view('store.reviews.store', [
            'reviews' => $query->paginate(10)->withQueryString(),
            'analytics' => $this->reviewService->storeAnalytics(),
            'filters' => [
                'rating' => $rating >= 1 && $rating <= 5 ? $rating : null,
                'sort' => $sort,
            ],
        ]);
    }

    public function storeShopReview(StoreShopReviewRequest $request): RedirectResponse
    {
        $this->reviewService->submitStoreReview(
            user: $request->user(),
            rating: $request->integer('rating'),
            reviewText: $request->string('review_text')->toString(),
        );

        return back()->with('success', 'Terima kasih! Ulasan toko Anda berhasil diterbitkan.');
    }

    public function update(UpdateReviewRequest $request, Review $review): RedirectResponse
    {
        Gate::authorize('update', $review);

        $this->reviewService->update(
            review: $review,
            rating: $request->integer('rating'),
            reviewText: $request->string('review_text')->toString(),
        );

        return back()->with('success', 'Your review has been updated.');
    }
}
