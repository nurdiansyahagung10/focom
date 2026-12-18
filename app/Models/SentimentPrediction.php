<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SentimentPrediction extends Model
{
    protected $fillable = [
        'review_id',
        'sentiment',
        'confidence',
        'probabilities',
        'model_version',
        'predicted_at',
    ];

    protected function casts(): array
    {
        return [
            'confidence' => 'float',
            'probabilities' => 'array',
            'predicted_at' => 'datetime',
        ];
    }

    public function review(): BelongsTo
    {
        return $this->belongsTo(Review::class);
    }
}
