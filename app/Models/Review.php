<?php

namespace App\Models;

use Database\Factories\ReviewFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

#[Fillable([
    'user_id',
    'product_id',
    'order_id',
    'source',
    'rating',
    'original_review_text',
    'review_text',
    'is_edited',
    'is_visible',
    'moderation_note',
    'edited_at',
])]
class Review extends Model
{
    /** @use HasFactory<ReviewFactory> */
    use HasFactory;

    public const int EDIT_WINDOW_DAYS = 7;

    /**
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'rating' => 'integer',
            'is_edited' => 'boolean',
            'is_visible' => 'boolean',
            'edited_at' => 'datetime',
        ];
    }

    /**
     * @return BelongsTo<User, $this>
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * @return BelongsTo<Product, $this>
     */
    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class)->withTrashed();
    }

    /**
     * @return BelongsTo<Order, $this>
     */
    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    /**
     * @return HasMany<ReviewAnnotation, $this>
     */
    public function annotations(): HasMany
    {
        return $this->hasMany(ReviewAnnotation::class);
    }

    /**
     * @return HasMany<ReviewSentiment, $this>
     */
    public function sentiments(): HasMany
    {
        return $this->hasMany(ReviewSentiment::class);
    }

    /**
     * @param  Builder<Review>  $query
     * @return Builder<Review>
     */
    public function scopeVisible(Builder $query): Builder
    {
        return $query->where('is_visible', true);
    }

    /**
     * @param  Builder<Review>  $query
     * @return Builder<Review>
     */
    public function scopeStoreReviews(Builder $query): Builder
    {
        return $query->whereNull('product_id');
    }

    public function isStoreReview(): bool
    {
        return $this->product_id === null;
    }

    public function canBeEdited(): bool
    {
        return $this->created_at !== null
            && $this->created_at->greaterThanOrEqualTo(now()->subDays(self::EDIT_WINDOW_DAYS));
    }

    public function isVerifiedPurchase(): bool
    {
        return $this->order_id !== null;
    }
}
