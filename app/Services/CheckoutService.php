<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ShippingMethod;
use App\Mail\OrderConfirmationMail;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Throwable;

class CheckoutService
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    /**
     * Process checkout inside a database transaction with pessimistic row locking.
     *
     * @param  array{recipient_name: string, phone: string, address_line: string, city: string, province: string, postal_code: string, label?: string}  $shippingAddress
     *
     * @throws ValidationException
     */
    public function placeOrder(
        User $user,
        array $shippingAddress,
        ShippingMethod $shippingMethod,
        PaymentMethod $paymentMethod,
        ?string $notes = null,
    ): Order {
        $cartItems = $this->cartService->items($user);

        if ($cartItems->isEmpty()) {
            throw ValidationException::withMessages([
                'cart' => 'Your shopping cart is empty.',
            ]);
        }

        $order = DB::transaction(function () use ($user, $cartItems, $shippingAddress, $shippingMethod, $paymentMethod, $notes): Order {
            $productIds = $cartItems->pluck('product.id')->all();

            // Lock product rows to prevent concurrent overselling
            $lockedProducts = Product::query()
                ->whereIn('id', $productIds)
                ->lockForUpdate()
                ->get()
                ->keyBy('id');

            $subtotal = 0;
            $preparedLines = [];

            foreach ($cartItems as $line) {
                /** @var ?Product $product */
                $product = $lockedProducts->get($line['product']->id);
                $qty = (int) $line['quantity'];

                if ($product === null || ! $product->is_active) {
                    throw ValidationException::withMessages([
                        'cart' => "{$line['product']->name} is no longer available.",
                    ]);
                }

                if ($product->stock < $qty) {
                    throw ValidationException::withMessages([
                        'cart' => "Insufficient stock for {$product->name}. Only {$product->stock} remaining.",
                    ]);
                }

                $lineTotal = $product->price * $qty;
                $subtotal += $lineTotal;

                $preparedLines[] = [
                    'product' => $product,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ];
            }

            $shippingCost = $shippingMethod->cost();
            $grandTotal = $subtotal + $shippingCost;

            $isSimulatedPaid = $paymentMethod === PaymentMethod::SimulatedTransfer;

            $order = Order::query()->create([
                'order_number' => $this->generateOrderNumber(),
                'user_id' => $user->id,
                'status' => $isSimulatedPaid ? OrderStatus::Confirmed : OrderStatus::Pending,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $grandTotal,
                'shipping_method' => $shippingMethod,
                'shipping_recipient' => $shippingAddress['recipient_name'],
                'shipping_phone' => $shippingAddress['phone'],
                'shipping_address_snapshot' => [
                    'label' => $shippingAddress['label'] ?? 'Shipping Address',
                    'recipient_name' => $shippingAddress['recipient_name'],
                    'phone' => $shippingAddress['phone'],
                    'address_line' => $shippingAddress['address_line'],
                    'city' => $shippingAddress['city'],
                    'province' => $shippingAddress['province'],
                    'postal_code' => $shippingAddress['postal_code'],
                ],
                'notes' => $notes,
                'placed_at' => now(),
            ]);

            foreach ($preparedLines as $line) {
                /** @var Product $product */
                $product = $line['product'];
                $qty = $line['quantity'];

                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_snapshot' => $product->unit->value,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $line['line_total'],
                ]);

                $product->decrement('stock', $qty);
                $product->increment('sold_count', $qty);
            }

            $order->payment()->create([
                'method' => $paymentMethod,
                'status' => $isSimulatedPaid ? PaymentStatus::Paid : PaymentStatus::Pending,
                'amount' => $grandTotal,
                'gateway_name' => $isSimulatedPaid ? 'simulated_gateway' : 'cod',
                'gateway_reference' => $isSimulatedPaid ? 'SIM-'.strtoupper(Str::random(10)) : null,
                'paid_at' => $isSimulatedPaid ? now() : null,
            ]);

            $this->cartService->clear($user);

            return $order->load(['items', 'payment']);
        });

        try {
            Mail::to($user->email)->send(new OrderConfirmationMail($order));
        } catch (Throwable $exception) {
            Log::warning('Failed to send order confirmation email.', [
                'order_id' => $order->id,
                'email' => $user->email,
                'reason' => $exception->getMessage(),
            ]);
        }

        return $order;
    }

    private function generateOrderNumber(): string
    {
        do {
            $number = 'FM-'.now()->format('Ymd').'-'.strtoupper(Str::random(6));
        } while (Order::query()->where('order_number', $number)->exists());

        return $number;
    }
}
