<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ModerateReviewRequest;
use App\Http\Requests\Admin\ReplyReviewRequest;
use App\Models\Product;
use App\Models\Review;
use App\Support\ProfanityDetector;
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
        $scope = $request->string('scope')->toString();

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
            ->when($scope === 'store', fn ($query) => $query->storeReviews())
            ->when($scope === 'flagged', function ($query): void {
                $query->where(function ($sub): void {
                    foreach (ProfanityDetector::words() as $word) {
                        $sub->orWhere('review_text', 'like', "%{$word}%");
                    }
                });
            })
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
        $review->load(['user', 'product', 'order', 'replier', 'annotations', 'sentiments']);

        return view('admin.reviews.show', [
            'review' => $review,
        ]);
    }

    public function reply(ReplyReviewRequest $request, Review $review): RedirectResponse
    {
        $replyText = trim((string) $request->input('admin_reply', ''));

        if ($replyText === '') {
            $review->update([
                'admin_reply' => null,
                'replied_by' => null,
                'replied_at' => null,
            ]);

            return redirect()
                ->route('admin.reviews.show', $review)
                ->with('success', 'Balasan toko dihapus.');
        }

        $review->update([
            'admin_reply' => $replyText,
            'replied_by' => $request->user()->id,
            'replied_at' => now(),
        ]);

        return redirect()
            ->route('admin.reviews.show', $review)
            ->with('success', 'Balasan toko berhasil diterbitkan.');
    }

    public function moderate(ModerateReviewRequest $request, Review $review): RedirectResponse
    {
        // original_review_text is NEVER modified during moderation to preserve ML research integrity.
        $isVisible = $request->boolean('is_visible');
        $note = $request->input('moderation_note');

        if (! $isVisible && ($note === null || trim((string) $note) === '') && $review->containsProfanity()) {
            $note = 'Hidden by admin: harsh/inappropriate language.';
        }

        $review->update([
            'is_visible' => $isVisible,
            'moderation_note' => $note,
        ]);

        $statusMessage = $isVisible
            ? 'Ulasan kini ditampilkan kembali di etalase.'
            : 'Ulasan disembunyikan dari etalase (teks asli tetap tersimpan untuk ML).';

        if ($request->boolean('quick')) {
            return back()->with('success', $statusMessage);
        }

        return redirect()
            ->route('admin.reviews.show', $review)
            ->with('success', $statusMessage);
    }
}
