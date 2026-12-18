<?php

namespace App\Http\Requests\Admin;

use App\Enums\SentimentLabel;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreReviewAnnotationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user()?->isAdmin() ?? false;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        return [
            'sentiment_label' => ['required', Rule::enum(SentimentLabel::class)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
