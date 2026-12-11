<?php

namespace App\Http\Requests\Admin;

use App\Enums\ProductUnit;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class UpdateProductRequest extends FormRequest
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
        $productId = $this->route('product')?->id;

        return [
            'category_id' => ['required', 'integer', 'exists:categories,id'],
            'name' => ['required', 'string', 'max:150'],
            'sku' => ['required', 'string', 'max:60', Rule::unique('products', 'sku')->ignore($productId)],
            'short_description' => ['nullable', 'string', 'max:280'],
            'description' => ['required', 'string', 'max:5000'],
            'price' => ['required', 'integer', 'min:0'],
            'unit' => ['required', Rule::enum(ProductUnit::class)],
            'unit_weight_grams' => ['nullable', 'integer', 'min:1', 'max:100000'],
            'stock' => ['required', 'integer', 'min:0'],
            'low_stock_threshold' => ['required', 'integer', 'min:0', 'max:1000'],
            'is_featured' => ['nullable', 'boolean'],
            'is_active' => ['nullable', 'boolean'],
            'spec_origin' => ['nullable', 'string', 'max:120'],
            'spec_taste' => ['nullable', 'string', 'max:150'],
            'spec_storage' => ['nullable', 'string', 'max:150'],
            'spec_size' => ['nullable', 'string', 'max:120'],
            'images' => ['nullable', 'array', 'max:5'],
            'images.*' => ['image', 'max:3072'],
        ];
    }

    /**
     * @return array<string, string>
     */
    public function specificationsArray(): array
    {
        return array_filter([
            'Origin' => $this->input('spec_origin'),
            'Taste Profile' => $this->input('spec_taste'),
            'Storage' => $this->input('spec_storage'),
            'Average Size' => $this->input('spec_size'),
        ], fn (mixed $value): bool => is_string($value) && trim($value) !== '');
    }
}
