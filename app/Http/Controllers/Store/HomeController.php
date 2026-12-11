<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Category;
use App\Models\Product;
use Illuminate\View\View;

class HomeController extends Controller
{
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

        return view('store.home', [
            'categories' => $categories,
            'bestSellers' => $bestSellers,
        ]);
    }

    public function about(): View
    {
        return view('store.about');
    }
}
