<?php

namespace App\Jobs;

use App\Models\Review;
use App\Services\SentimentAnalysisService;
use Illuminate\Bus\Queueable;
use Illuminate\Contracts\Queue\ShouldQueue;
use Illuminate\Foundation\Bus\Dispatchable;
use Illuminate\Queue\InteractsWithQueue;
use Illuminate\Queue\SerializesModels;

class AnalyzeReviewSentiment implements ShouldQueue
{
    use Dispatchable, InteractsWithQueue, Queueable, SerializesModels;

    public int $tries = 3;

    public int $timeout = 30;

    public function backoff(): array
    {
        return [10, 30, 60];
    }

    public function __construct(
        public int $reviewId
    ) {}

    public function handle(SentimentAnalysisService $service): void
    {
        $review = Review::findOrFail($this->reviewId);

        $result = $service->analyze(
            $review->original_review_text
        );

        $review->sentimentPredictions()->updateOrCreate(
            [
                'model_version' => $result['model_version'],
            ],
            [
                'sentiment' => $result['sentiment'],
                'confidence' => $result['confidence'],
                'probabilities' => $result['probabilities'],
                'predicted_at' => now(),
            ]
        );
    }
}
