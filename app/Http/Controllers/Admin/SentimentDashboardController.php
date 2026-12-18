<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SentimentLabel;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewAnnotation;
use App\Models\ReviewSentiment;
use App\Models\SentimentModel;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class SentimentDashboardController extends Controller
{
    public function index(): View
    {
        $totalReviews = Review::query()->count();
        $annotatedCount = ReviewAnnotation::query()->distinct('review_id')->count('review_id');
        $activeModel = SentimentModel::query()->where('is_active', true)->latest('trained_at')->first();

        $analyzedQuery = ReviewSentiment::query()
            ->when($activeModel !== null, fn ($q) => $q->where('sentiment_model_id', $activeModel->id));

        $analyzedCount = (clone $analyzedQuery)->count();
        $positiveCount = (clone $analyzedQuery)->where('sentiment_label', SentimentLabel::Positive)->count();
        $negativeCount = (clone $analyzedQuery)->where('sentiment_label', SentimentLabel::Negative)->count();

        $positivePct = $analyzedCount > 0 ? round(($positiveCount / $analyzedCount) * 100, 1) : 0.0;
        $negativePct = $analyzedCount > 0 ? round(($negativeCount / $analyzedCount) * 100, 1) : 0.0;

        return view('admin.sentiment.index', [
            'stats' => [
                'total_reviews' => $totalReviews,
                'annotated_reviews' => $annotatedCount,
                'analyzed_reviews' => $analyzedCount,
                'positive_count' => $positiveCount,
                'negative_count' => $negativeCount,
                'positive_pct' => $positivePct,
                'negative_pct' => $negativePct,
            ],
            'activeModel' => $activeModel,
        ]);
    }

    /**
     * Export immutable review records as CSV for the future Python/Sastrawi/Naive Bayes ML pipeline.
     */
    public function exportCsv(): StreamedResponse
    {
        $filename = 'freshmart-reviews-dataset-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'review_id',
                'user_id',
                'product_id',
                'product_name',
                'order_id',
                'rating',
                'original_review_text',
                'created_at',
            ]);

            Review::query()
                ->with('product:id,name')
                ->orderBy('id')
                ->chunk(200, function ($reviews) use ($handle): void {
                    foreach ($reviews as $review) {
                        fputcsv($handle, [
                            $review->id,
                            $review->user_id,
                            $review->product_id,
                            $review->product?->name ?? '',
                            $review->order_id,
                            $review->rating,
                            $review->original_review_text,
                            $review->created_at?->toIso8601String(),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }

    /**
     * Export manually annotated reviews (ground-truth labels) for Naive Bayes training & evaluation.
     */
    public function exportLabeledCsv(): StreamedResponse
    {
        $filename = 'freshmart-labeled-sentiment-dataset-'.now()->format('Ymd').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');
            if ($handle === false) {
                return;
            }

            fputcsv($handle, [
                'review_id',
                'product_id',
                'product_name',
                'rating',
                'original_review_text',
                'annotated_sentiment_label',
                'annotator_count',
                'agreement_status',
                'annotated_at',
            ]);

            Review::query()
                ->whereHas('annotations')
                ->with(['product:id,name', 'annotations'])
                ->orderBy('id')
                ->chunk(200, function ($reviews) use ($handle): void {
                    foreach ($reviews as $review) {
                        $labels = $review->annotations
                            ->pluck('sentiment_label')
                            ->map(fn (SentimentLabel $label): string => $label->value);

                        $counts = $labels->countBy();
                        $topLabel = $counts->sortDesc()->keys()->first() ?? '';
                        $agreement = $counts->count() === 1 ? 'unanimous' : 'split';
                        $latestAnnotatedAt = $review->annotations->max('annotated_at');

                        fputcsv($handle, [
                            $review->id,
                            $review->product_id,
                            $review->product?->name ?? '',
                            $review->rating,
                            $review->original_review_text,
                            $topLabel,
                            $review->annotations->count(),
                            $agreement,
                            $latestAnnotatedAt?->toIso8601String() ?? '',
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv; charset=UTF-8',
        ]);
    }
}
