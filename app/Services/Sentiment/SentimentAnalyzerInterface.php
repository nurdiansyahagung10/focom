<?php

namespace App\Services\Sentiment;

use App\Enums\SentimentLabel;
use App\Models\Review;

/**
 * Contract for the future Python/FastAPI Multinomial Naive Bayes sentiment service.
 */
interface SentimentAnalyzerInterface
{
    /**
     * Predict sentiment for a customer review using its immutable original_review_text.
     *
     * @return array{sentiment_label: SentimentLabel, confidence_score: float, model_version: string}
     */
    public function analyze(Review $review): array;
}
