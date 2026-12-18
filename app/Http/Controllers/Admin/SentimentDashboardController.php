<?php

namespace App\Http\Controllers\Admin;

use App\Enums\SentimentLabel;
use App\Http\Controllers\Controller;
use App\Models\Review;
use App\Models\ReviewAnnotation;
use App\Models\ReviewSentiment;
use App\Models\SentimentModel;
use App\Services\SentimentAnalysisService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Carbon;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class SentimentDashboardController extends Controller
{
    public function __construct(
        private readonly SentimentAnalysisService $sentimentService,
    ) {}

    public function index(): View
    {
        $totalReviews = Review::query()->count();
        $annotatedCount = ReviewAnnotation::query()->distinct('review_id')->count('review_id');
        $apiHealth = $this->sentimentService->health();
        $activeModel = $this->sentimentService->syncModelRecord($apiHealth['model_version']);

        $analyzedQuery = ReviewSentiment::query()
            ->when($activeModel !== null, fn ($q) => $q->where('sentiment_model_id', $activeModel->id));

        $analyzedCount = (clone $analyzedQuery)->count();
        $positiveCount = (clone $analyzedQuery)->where('sentiment_label', SentimentLabel::Positive)->count();
        $neutralCount = (clone $analyzedQuery)->where('sentiment_label', SentimentLabel::Neutral)->count();
        $negativeCount = (clone $analyzedQuery)->where('sentiment_label', SentimentLabel::Negative)->count();

        $positivePct = $analyzedCount > 0 ? round(($positiveCount / $analyzedCount) * 100, 1) : 0.0;
        $neutralPct = $analyzedCount > 0 ? round(($neutralCount / $analyzedCount) * 100, 1) : 0.0;
        $negativePct = $analyzedCount > 0 ? round(($negativeCount / $analyzedCount) * 100, 1) : 0.0;

        $unanalyzedCount = Review::query()
            ->when(
                $activeModel !== null,
                fn ($q) => $q->whereDoesntHave('sentiments', fn ($s) => $s->where('sentiment_model_id', $activeModel->id)),
                fn ($q) => $q->whereDoesntHave('sentiments'),
            )
            ->count();

        $recentPredictions = ReviewSentiment::query()
            ->with(['review.user', 'review.product'])
            ->latest('predicted_at')
            ->limit(8)
            ->get();

        // Monthly Sentiment Trend (Last 6 Months)
        $startMonth = Carbon::now()->startOfMonth()->subMonths(5);
        $monthlyRaw = ReviewSentiment::query()
            ->when($activeModel !== null, fn ($q) => $q->where('sentiment_model_id', $activeModel->id))
            ->where('predicted_at', '>=', $startMonth)
            ->get(['sentiment_label', 'predicted_at']);

        $trendLabels = [];
        $trendPositive = [];
        $trendNeutral = [];
        $trendNegative = [];

        for ($i = 5; $i >= 0; $i--) {
            $month = Carbon::now()->startOfMonth()->subMonths($i);
            $monthKey = $month->format('Y-m');
            $trendLabels[] = $month->translatedFormat('M Y');

            $bucket = $monthlyRaw->filter(
                fn (ReviewSentiment $row): bool => $row->predicted_at?->format('Y-m') === $monthKey
            );

            $trendPositive[] = $bucket->where('sentiment_label', SentimentLabel::Positive)->count();
            $trendNeutral[] = $bucket->where('sentiment_label', SentimentLabel::Neutral)->count();
            $trendNegative[] = $bucket->where('sentiment_label', SentimentLabel::Negative)->count();
        }

        // Model Version Performance Comparison
        $modelVersions = SentimentModel::query()
            ->withCount('predictions')
            ->orderByDesc('is_active')
            ->latest('trained_at')
            ->latest('id')
            ->get();

        $modelComparison = [
            'labels' => $modelVersions->map(fn (SentimentModel $m): string => 'v'.$m->version)->values()->all(),
            'accuracy' => $modelVersions->map(fn (SentimentModel $m): float => $m->accuracy !== null ? round($m->accuracy * 100, 1) : 0.0)->values()->all(),
            'precision' => $modelVersions->map(fn (SentimentModel $m): float => $m->precision_score !== null ? round($m->precision_score * 100, 1) : 0.0)->values()->all(),
            'recall' => $modelVersions->map(fn (SentimentModel $m): float => $m->recall_score !== null ? round($m->recall_score * 100, 1) : 0.0)->values()->all(),
            'f1' => $modelVersions->map(fn (SentimentModel $m): float => $m->f1_score !== null ? round($m->f1_score * 100, 1) : 0.0)->values()->all(),
        ];

        return view('admin.sentiment.index', [
            'stats' => [
                'total_reviews' => $totalReviews,
                'annotated_reviews' => $annotatedCount,
                'analyzed_reviews' => $analyzedCount,
                'unanalyzed_reviews' => $unanalyzedCount,
                'positive_count' => $positiveCount,
                'neutral_count' => $neutralCount,
                'negative_count' => $negativeCount,
                'positive_pct' => $positivePct,
                'neutral_pct' => $neutralPct,
                'negative_pct' => $negativePct,
            ],
            'activeModel' => $activeModel,
            'apiHealth' => $apiHealth,
            'recentPredictions' => $recentPredictions,
            'monthlyTrend' => [
                'labels' => $trendLabels,
                'positive' => $trendPositive,
                'neutral' => $trendNeutral,
                'negative' => $trendNegative,
            ],
            'modelVersions' => $modelVersions,
            'modelComparison' => $modelComparison,
        ]);
    }

    public function analyzePending(): RedirectResponse
    {
        $activeModel = SentimentModel::query()->where('is_active', true)->latest('trained_at')->first();

        $pendingReviews = Review::query()
            ->when(
                $activeModel !== null,
                fn ($q) => $q->whereDoesntHave('sentiments', fn ($s) => $s->where('sentiment_model_id', $activeModel->id)),
                fn ($q) => $q->whereDoesntHave('sentiments'),
            )
            ->orderBy('id')
            ->limit(25)
            ->get();

        if ($pendingReviews->isEmpty()) {
            return back()->with('info', 'All reviews have already been analyzed.');
        }

        $processed = 0;

        try {
            foreach ($pendingReviews as $review) {
                $this->sentimentService->predictAndStore($review);
                $processed++;
            }
        } catch (Throwable $exception) {
            return back()->with('error', "Sentiment API error after {$processed} review(s): {$exception->getMessage()}");
        }

        return back()->with('success', "Analyzed {$processed} review(s) and saved predictions to review_sentiments.");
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
