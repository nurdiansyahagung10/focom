<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateReviewRequest;
use App\Models\Product;
use App\Models\Review;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ReviewController extends Controller
{
    public function index(Request $request): View
    {
        $search = trim($request->string('search')->toString());
        $productId = $request->integer('product_id');
        $rating = $request->integer('rating');
        $visibility = $request->string('visibility')->toString();

        $reviews = Review::query()
            ->with(['user', 'product', 'order'])
            ->when($search !== '', function ($query) use ($search): void {
                $query->where(function ($sub) use ($search): void {
                    $sub->where('review_text', 'like', "%{$search}%")
                        ->orWhere('original_review_text', 'like', "%{$search}%")
                        ->orWhereHas('user', fn ($u) => $u->where('name', 'like', "%{$search}%"));
                });
            })
            ->when($productId > 0, fn ($query) => $query->where('product_id', $productId))
            ->when($rating >= 1 && $rating <= 5, fn ($query) => $query->where('rating', $rating))
            ->when($visibility === 'visible', fn ($query) => $query->where('is_visible', true))
            ->when($visibility === 'hidden', fn ($query) => $query->where('is_visible', false))
            ->latest('created_at')
            ->paginate(12)
            ->withQueryString();

        return view('admin.reviews.index', [
            'reviews' => $reviews,
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
        ]);
    }

    public function show(Review $review): View
    {
        $review->load(['user', 'product', 'order', 'annotations', 'sentiments']);

        return view('admin.reviews.show', [
            'review' => $review,
        ]);
    }

    public function moderate(ModerateReviewRequest $request, Review $review): RedirectResponse
    {
        // original_review_text is NEVER modified during moderation to preserve ML research integrity.
        $review->update([
            'is_visible' => $request->boolean('is_visible'),
            'moderation_note' => $request->input('moderation_note'),
        ]);

        return redirect()
            ->route('admin.reviews.show', $review)
            ->with('success', 'Review moderation status updated (original text preserved for ML).');
    }
}
