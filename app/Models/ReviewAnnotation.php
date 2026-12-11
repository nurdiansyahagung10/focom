<?php

namespace App\Models;

use App\Enums\SentimentLabel;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

#[Fillable(['review_id', 'annotator_id', 'sentiment_label', 'notes', 'annotated_at'])]
class ReviewAnnotation extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'sentiment_label' => SentimentLabel::class,
            'annotated_at' => 'datetime',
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
     * @return BelongsTo<User, $this>
     */
    public function annotator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'annotator_id');
    }
}
