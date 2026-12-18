<?php

namespace App\Services;

use App\Enums\SentimentLabel;
use App\Models\Review;
use App\Models\ReviewSentiment;
use App\Models\SentimentModel;
use Illuminate\Support\Facades\Http;
use RuntimeException;
use Throwable;

class SentimentAnalysisService
{
    /**
     * @return array{
     *     sentiment: string,
     *     confidence: float,
     *     probabilities: array<string, float>,
     *     model_version: string,
     *     original_text?: string,
     *     processed_text?: string
     * }
     */
    public function analyze(string $text): array
    {
        $url = rtrim((string) config('services.sentiment.url'), '/');

        $response = Http::acceptJson()
            ->timeout((int) config('services.sentiment.timeout', 15))
            ->post($url.'/api/v1/predict', [
                'text' => $text,
            ]);

        $response->throw();

        $result = $response->json();

        if (
            ! is_array($result)
            || ! isset($result['sentiment'], $result['confidence'], $result['probabilities'], $result['model_version'])
            || ! is_array($result['probabilities'])
        ) {
            throw new RuntimeException('Invalid response from sentiment analysis API.');
        }

        return $result;
    }

    /**
     * Check whether the Python FastAPI sentiment service is reachable.
     *
     * @return array{online: bool, model_version: ?string}
     */
    public function health(): array
    {
        $url = rtrim((string) config('services.sentiment.url'), '/');

        try {
            $response = Http::acceptJson()
                ->connectTimeout(2)
                ->timeout(2)
                ->get($url.'/health');

            if ($response->successful()) {
                return [
                    'online' => true,
                    'model_version' => $response->json('model_version'),
                ];
            }
        } catch (Throwable) {
            // FastAPI service is offline or unreachable.
        }

        return [
            'online' => false,
            'model_version' => null,
        ];
    }

    /**
     * Load evaluation metrics from ml-service/models/metrics.json when available.
     *
     * @return array{
     *     version: ?string,
     *     accuracy: ?float,
     *     precision_score: ?float,
     *     recall_score: ?float,
     *     f1_score: ?float,
     *     metadata: ?array<string, mixed>
     * }|null
     */
    public function readMetricsFile(): ?array
    {
        $path = base_path('ml-service/models/metrics.json');

        if (! is_file($path)) {
            return null;
        }

        $decoded = json_decode((string) file_get_contents($path), true);

        if (! is_array($decoded)) {
            return null;
        }

        $weighted = is_array($decoded['classification_report']['weighted avg'] ?? null)
            ? $decoded['classification_report']['weighted avg']
            : [];

        return [
            'version' => isset($decoded['version']) ? (string) $decoded['version'] : null,
            'accuracy' => isset($decoded['accuracy']) ? round((float) $decoded['accuracy'], 4) : null,
            'precision_score' => isset($weighted['precision']) ? round((float) $weighted['precision'], 4) : null,
            'recall_score' => isset($weighted['recall']) ? round((float) $weighted['recall'], 4) : null,
            'f1_score' => isset($weighted['f1-score']) ? round((float) $weighted['f1-score'], 4) : null,
            'metadata' => [
                'total_data' => $decoded['total_data'] ?? null,
                'train_data' => $decoded['train_data'] ?? null,
                'test_data' => $decoded['test_data'] ?? null,
                'labels' => $decoded['labels'] ?? [],
            ],
        ];
    }

    /**
     * Ensure a SentimentModel record exists and is hydrated with metrics from metrics.json.
     */
    public function syncModelRecord(?string $version = null): ?SentimentModel
    {
        $metrics = $this->readMetricsFile();
        $resolvedVersion = $version ?? $metrics['version'] ?? null;

        if ($resolvedVersion === null) {
            return SentimentModel::query()->where('is_active', true)->latest('trained_at')->first();
        }

        $metricsMatch = $metrics !== null && ($metrics['version'] === null || $metrics['version'] === $resolvedVersion);

        $model = SentimentModel::query()->firstOrCreate(
            ['version' => $resolvedVersion],
            [
                'name' => 'FreshMart Naive Bayes',
                'algorithm' => 'tfidf_multinomial_naive_bayes',
                'accuracy' => $metricsMatch ? $metrics['accuracy'] : null,
                'precision_score' => $metricsMatch ? $metrics['precision_score'] : null,
                'recall_score' => $metricsMatch ? $metrics['recall_score'] : null,
                'f1_score' => $metricsMatch ? $metrics['f1_score'] : null,
                'metadata' => $metricsMatch ? $metrics['metadata'] : null,
                'is_active' => true,
                'trained_at' => now(),
            ],
        );

        if ($metricsMatch && ($model->accuracy === null || $model->f1_score === null || $model->precision_score === null)) {
            $model->update([
                'accuracy' => $metrics['accuracy'],
                'precision_score' => $metrics['precision_score'],
                'recall_score' => $metrics['recall_score'],
                'f1_score' => $metrics['f1_score'],
                'metadata' => $metrics['metadata'],
            ]);
        }

        return $model;
    }

    /**
     * Run sentiment prediction on a review's immutable original text and store it in review_sentiments.
     */
    public function predictAndStore(Review $review): ReviewSentiment
    {
        $result = $this->analyze($review->original_review_text);

        $label = SentimentLabel::from(strtolower((string) $result['sentiment']));
        $version = (string) $result['model_version'];

        /** @var SentimentModel $model */
        $model = $this->syncModelRecord($version);

        return ReviewSentiment::query()->updateOrCreate(
            [
                'review_id' => $review->id,
                'sentiment_model_id' => $model->id,
            ],
            [
                'sentiment_label' => $label,
                'model_version' => $version,
                'confidence_score' => round((float) $result['confidence'], 4),
                'probabilities' => $result['probabilities'],
                'processed_text' => isset($result['processed_text']) ? (string) $result['processed_text'] : null,
                'predicted_at' => now(),
            ],
        );
    }
}
