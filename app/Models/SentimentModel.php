<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'name',
    'version',
    'algorithm',
    'accuracy',
    'precision_score',
    'recall_score',
    'f1_score',
    'metadata',
    'is_active',
    'trained_at',
])]
class SentimentModel extends Model
{
    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'accuracy' => 'float',
            'precision_score' => 'float',
            'recall_score' => 'float',
            'f1_score' => 'float',
            'metadata' => 'array',
            'is_active' => 'boolean',
            'trained_at' => 'datetime',
        ];
    }

    /**
     * @return HasMany<ReviewSentiment, $this>
     */
    public function predictions(): HasMany
    {
        return $this->hasMany(ReviewSentiment::class);
    }
}
