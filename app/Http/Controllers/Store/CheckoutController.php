<?php

namespace App\Http\Controllers\Store;

use App\Enums\PaymentMethod;
use App\Enums\ShippingMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\CheckoutRequest;
use App\Models\UserAddress;
use App\Services\CartService;
use App\Services\CheckoutService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
        private readonly CheckoutService $checkoutService,
    ) {}

    public function create(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $items = $this->cartService->items($user);

        if ($items->isEmpty()) {
            return redirect()
                ->route('cart.index')
                ->with('info', 'Add fresh fruits to your cart before proceeding to checkout.');
        }

        $addresses = $user->addresses()
            ->orderByDesc('is_default')
            ->latest('id')
            ->get();

        return view('store.checkout.create', [
            'user' => $user,
            'items' => $items,
            'subtotal' => (int) $items->sum('line_total'),
            'addresses' => $addresses,
            'shippingMethods' => ShippingMethod::cases(),
            'paymentMethods' => PaymentMethod::cases(),
        ]);
    }

    public function store(CheckoutRequest $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        if ($request->filled('address_id')) {
            /** @var UserAddress $address */
            $address = $user->addresses()->findOrFail($request->integer('address_id'));
            $shippingSnapshot = $address->toOrderSnapshot();
        } else {
            $shippingSnapshot = [
                'label' => 'Shipping Address',
                'recipient_name' => $validated['recipient_name'],
                'phone' => $validated['phone'],
                'address_line' => $validated['address_line'],
                'city' => $validated['city'],
                'province' => $validated['province'],
                'postal_code' => $validated['postal_code'],
            ];

            if ($request->boolean('save_address')) {
                $user->addresses()->create([
                    ...$shippingSnapshot,
                    'is_default' => $user->addresses()->doesntExist(),
                ]);
            }
        }

        $order = $this->checkoutService->placeOrder(
            user: $user,
            shippingAddress: $shippingSnapshot,
            shippingMethod: ShippingMethod::from($validated['shipping_method']),
            paymentMethod: PaymentMethod::from($validated['payment_method']),
            notes: $validated['notes'] ?? null,
        );

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} confirmed! Thank you for shopping with FreshMart.");
    }
}
