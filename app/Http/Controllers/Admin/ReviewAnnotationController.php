<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SentimentLabel;
use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\ImportReviewsRequest;
use App\Http\Requests\Admin\StoreReviewAnnotationRequest;
use App\Jobs\AnalyzeReviewSentiment;
use App\Models\Product;
use App\Models\Review;
use App\Models\ReviewAnnotation;
use App\Services\ReviewImportService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ReviewAnnotationController extends Controller
{
    public function index(Request $request): View
    {
        $annotatorId = $request->user()->id;
        $status = $request->string('status', 'unannotated')->toString();
        $search = trim($request->string('search')->toString());
        $productId = $request->integer('product_id');

        $reviews = Review::query()
            ->with(['user:id,name', 'product:id,name', 'order:id,order_number', 'annotations.annotator:id,name'])
            ->when($status === 'unannotated', fn($query) => $query->whereDoesntHave(
                'annotations',
                fn($sub) => $sub->where('annotator_id', $annotatorId)
            ))
            ->when($status === 'annotated', fn($query) => $query->whereHas(
                'annotations',
                fn($sub) => $sub->where('annotator_id', $annotatorId)
            ))
            ->when($search !== '', fn($query) => $query->where('original_review_text', 'like', "%{$search}%"))
            ->when($productId > 0, fn($query) => $query->where('product_id', $productId))
            ->latest('created_at')
            ->paginate(10)
            ->withQueryString();

        $totalReviews = Review::query()->count();
        $myAnnotatedCount = ReviewAnnotation::query()->where('annotator_id', $annotatorId)->count();
        $myPositiveCount = ReviewAnnotation::query()
            ->where('annotator_id', $annotatorId)
            ->where('sentiment_label', SentimentLabel::Positive)
            ->count();
        $myNegativeCount = ReviewAnnotation::query()
            ->where('annotator_id', $annotatorId)
            ->where('sentiment_label', SentimentLabel::Negative)
            ->count();

        $progressPct = $totalReviews > 0 ? (int) round(($myAnnotatedCount / $totalReviews) * 100) : 0;

        return view('admin.sentiment.annotations', [
            'reviews' => $reviews,
            'products' => Product::query()->orderBy('name')->get(['id', 'name']),
            'currentStatus' => $status,
            'stats' => [
                'total' => $totalReviews,
                'annotated' => $myAnnotatedCount,
                'remaining' => max(0, $totalReviews - $myAnnotatedCount),
                'positive' => $myPositiveCount,
                'negative' => $myNegativeCount,
                'progress_pct' => $progressPct,
            ],
        ]);
    }

    public function store(StoreReviewAnnotationRequest $request, Review $review): RedirectResponse
    {
        $label = SentimentLabel::from($request->string('sentiment_label')->toString());

        ReviewAnnotation::query()->updateOrCreate(
            [
                'review_id' => $review->id,
                'annotator_id' => $request->user()->id,
            ],
            [
                'sentiment_label' => $label,
                'notes' => $request->input('notes'),
                'annotated_at' => now(),
            ],
        );


        AnalyzeReviewSentiment::dispatch($review->id);

        return back()->with('success', "Review #{$review->id} labeled as {$label->label()}.");
    }

    public function destroy(Request $request, Review $review): RedirectResponse
    {
        ReviewAnnotation::query()
            ->where('review_id', $review->id)
            ->where('annotator_id', $request->user()->id)
            ->delete();

        return back()->with('success', "Your annotation for review #{$review->id} has been cleared.");
    }

    public function import(ImportReviewsRequest $request, ReviewImportService $importService): RedirectResponse
    {
        $defaultProduct = $request->filled('default_product_id')
            ? Product::query()->find($request->integer('default_product_id'))
            : null;

        $result = $importService->import(
            file: $request->file('csv_file'),
            importer: $request->user(),
            defaultProduct: $defaultProduct,
            makeVisible: $request->boolean('make_visible'),
        );

        $message = "Imported {$result['imported']} review(s)";
        if ($result['annotated'] > 0) {
            $message .= " ({$result['annotated']} pre-labeled)";
        }
        if ($result['skipped'] > 0) {
            $message .= ", skipped {$result['skipped']} duplicate/invalid row(s)";
        }

        return redirect()
            ->route('admin.sentiment.annotations.index', ['status' => 'unannotated'])
            ->with('success', $message . '.');
    }

    public function downloadImportTemplate(): StreamedResponse
    {
        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, ['product_slug', 'rating', 'review_text', 'sentiment_label']);
            fputcsv($handle, ['harumanis-mango', 5, 'Mangga manis banget, daging tebal dan pengiriman sangat cepat.', 'positive']);
            fputcsv($handle, ['lembang-highland-strawberries', 2, 'Beberapa stroberi datang agak lembek karena pengemasan kurang rapi.', 'negative']);
            fputcsv($handle, ['sweet-fuji-apples', 4, 'Apel renyah dan segar, ukuran sedang tapi rasanya manis alami.', '']);

            fclose($handle);
        }, 'freshmart-reviews-import-template.csv', [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
