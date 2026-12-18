<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Models\Review;
use App\Services\ReviewService;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
    ) {}

    public function index(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->limit(5)
            ->get();

        $bestSellers = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->withCount(['reviews as visible_reviews_count' => fn ($query) => $query->visible()])
            ->withAvg(['reviews as visible_reviews_avg_rating' => fn ($query) => $query->visible()], 'rating')
            ->orderByDesc('is_featured')
            ->orderByDesc('sold_count')
            ->limit(8)
            ->get();

        $storeReviews = Review::query()
            ->visible()
            ->with('user')
            ->latest('created_at')
            ->limit(6)
            ->get();

        return view('store.home', [
            'categories' => $categories,
            'bestSellers' => $bestSellers,
            'storeReviews' => $storeReviews,
            'storeRatingSummary' => $this->reviewService->storeRatingSummary(),
        ]);
    }

    public function about(): View
    {
        $showcaseProducts = Product::query()
            ->active()
            ->with('images')
            ->orderByDesc('is_featured')
            ->orderByDesc('sold_count')
            ->limit(3)
            ->get();

        $storeSummary = $this->reviewService->storeRatingSummary();

        return view('store.about', [
            'showcaseProducts' => $showcaseProducts,
            'stats' => [
                'products' => Product::query()->active()->count(),
                'categories' => Category::query()->active()->count(),
                'reviews' => $storeSummary['total'],
                'avg_rating' => $storeSummary['average'],
            ],
        ]);
    }
}
