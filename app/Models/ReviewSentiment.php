<?php

namespace App\Models;

use App\Enums\SentimentLabel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable([
    'review_id',
    'sentiment_model_id',
    'sentiment_label',
    'model_version',
    'confidence_score',
    'probabilities',
    'processed_text',
    'predicted_at',
])]
class ReviewSentiment extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sentiment_label' => SentimentLabel::class,
            'confidence_score' => 'float',
            'probabilities' => 'array',
            'predicted_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<Review, $this>
     */
    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }

    /**
     * @return BelongsTo<SentimentModel, $this>
     */
    public function sentimentModel(): BelongsTo
    {
        return $this->belongsTo(SentimentModel::class);
    }
}
