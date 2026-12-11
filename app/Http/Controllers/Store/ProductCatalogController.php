<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use App\Services\ReviewService;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProductCatalogController extends Controller
{
    public function __construct(
        private readonly ReviewService $reviewService,
    ) {}

    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $categorySlug = trim($request->string('category')->toString());
        $minPrice = $request->filled('min_price') ? max(0, $request->integer('min_price')) : null;
        $maxPrice = $request->filled('max_price') ? max(0, $request->integer('max_price')) : null;
        $sort = $request->string('sort', 'popular')->toString();

        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        $activeCategory = $categorySlug !== ''
            ? $categories->firstWhere('slug', $categorySlug)
            : null;

        $productsQuery = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->withCount(['reviews as visible_reviews_count' => fn ($query) => $query->visible()])
            ->withAvg(['reviews as visible_reviews_avg_rating' => fn ($query) => $query->visible()], 'rating')
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('name', 'like', "%{$search}%")
                        ->orWhere('short_description', 'like', "%{$search}%")
                        ->orWhere('description', 'like', "%{$search}%");
                });
            })
            ->when($activeCategory !== null, fn ($query) => $query->where('category_id', $activeCategory->id))
            ->when($minPrice !== null, fn ($query) => $query->where('price', '>=', $minPrice))
            ->when($maxPrice !== null, fn ($query) => $query->where('price', '<=', $maxPrice));

        match ($sort) {
            'price_asc' => $productsQuery->orderBy('price')->orderByDesc('sold_count'),
            'price_desc' => $productsQuery->orderByDesc('price')->orderByDesc('sold_count'),
            'newest' => $productsQuery->latest('id'),
            default => $productsQuery->orderByDesc('sold_count')->orderByDesc('is_featured')->latest('id'),
        };

        $products = $productsQuery->paginate(12)->withQueryString();

        return view('store.products.index', [
            'products' => $products,
            'categories' => $categories,
            'activeCategory' => $activeCategory,
            'filters' => [
                'search' => $search,
                'category' => $categorySlug,
                'min_price' => $minPrice,
                'max_price' => $maxPrice,
                'sort' => $sort,
            ],
        ]);
    }

    public function categories(): View
    {
        $categories = Category::query()
            ->active()
            ->withCount(['products' => fn ($query) => $query->active()])
            ->with([
                'products' => fn ($query) => $query
                    ->active()
                    ->with('images')
                    ->orderByDesc('sold_count')
                    ->limit(3),
            ])
            ->orderBy('sort_order')
            ->orderBy('name')
            ->get();

        return view('store.categories.index', [
            'categories' => $categories,
        ]);
    }

    public function show(Request $request, Product $product): View
    {
        abort_unless($product->is_active, 404);

        $product->load(['category', 'seller', 'images']);

        $ratingSummary = $this->reviewService->productRatingSummary($product);
        $reviews = $product->reviews()
            ->visible()
            ->with('user')
            ->latest('created_at')
            ->paginate(8);

        $eligibleOrder = $request->user() !== null
            ? $this->reviewService->eligibleOrderForProduct($request->user(), $product)
            : null;

        $relatedProducts = Product::query()
            ->active()
            ->with(['category', 'images'])
            ->withCount(['reviews as visible_reviews_count' => fn ($query) => $query->visible()])
            ->withAvg(['reviews as visible_reviews_avg_rating' => fn ($query) => $query->visible()], 'rating')
            ->where('category_id', $product->category_id)
            ->whereKeyNot($product->id)
            ->orderByDesc('sold_count')
            ->limit(4)
            ->get();

        return view('store.products.show', [
            'product' => $product,
            'ratingSummary' => $ratingSummary,
            'reviews' => $reviews,
            'eligibleOrder' => $eligibleOrder,
            'relatedProducts' => $relatedProducts,
        ]);
    }
}
