<?php

namespace App\Http\Requests\Store;

use App\Enums\PaymentMethod;
use App\Enums\ShippingMethod;
use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class CheckoutRequest extends FormRequest
{
    public function authorize(): bool
    {
        return $this->user() !== null;
    }

    /**
     * @return array<string, array<int, mixed>>
     */
    public function rules(): array
    {
        $usingSavedAddress = $this->filled('address_id');

        return [
            'address_id' => [
                'nullable',
                'integer',
                Rule::exists('user_addresses', 'id')->where('user_id', $this->user()?->id),
            ],
            'recipient_name' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:120'],
            'phone' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:30'],
            'address_line' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:500'],
            'city' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:100'],
            'province' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:100'],
            'postal_code' => [$usingSavedAddress ? 'nullable' : 'required', 'string', 'max:20'],
            'save_address' => ['nullable', 'boolean'],
            'shipping_method' => ['required', Rule::enum(ShippingMethod::class)],
            'payment_method' => ['required', Rule::enum(PaymentMethod::class)],
            'notes' => ['nullable', 'string', 'max:500'],
        ];
    }
}
