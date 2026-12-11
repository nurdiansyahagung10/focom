<?php

namespace App\Services;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class OrderService
{
    /**
     * Cancel an eligible order and atomically restore product inventory.
     *
     * @throws ValidationException
     */
    public function cancel(Order $order): Order
    {
        if (! $order->status->canBeCancelledByCustomer()) {
            throw ValidationException::withMessages([
                'order' => 'This order can no longer be cancelled.',
            ]);
        }

        return $this->updateStatus($order, OrderStatus::Cancelled);
    }

    /**
     * Transition an order to a new status with inventory and payment side-effects.
     */
    public function updateStatus(Order $order, OrderStatus $newStatus): Order
    {
        return DB::transaction(function () use ($order, $newStatus): Order {
            $order->load(['items', 'payment']);
            $previousStatus = $order->status;

            if ($previousStatus === $newStatus) {
                return $order;
            }

            $updates = ['status' => $newStatus];

            if ($newStatus === OrderStatus::Delivered && $order->delivered_at === null) {
                $updates['delivered_at'] = now();

                if ($order->payment !== null && $order->payment->method === PaymentMethod::CashOnDelivery && $order->payment->status === PaymentStatus::Pending) {
                    $order->payment->update([
                        'status' => PaymentStatus::Paid,
                        'paid_at' => now(),
                    ]);
                }
            }

            if ($newStatus === OrderStatus::Cancelled && $previousStatus !== OrderStatus::Cancelled) {
                $updates['cancelled_at'] = now();

                foreach ($order->items as $item) {
                    $product = Product::withTrashed()->lockForUpdate()->find($item->product_id);
                    if ($product !== null) {
                        $product->increment('stock', $item->quantity);
                        $product->update([
                            'sold_count' => max(0, $product->sold_count - $item->quantity),
                        ]);
                    }
                }

                if ($order->payment !== null) {
                    $order->payment->update([
                        'status' => $order->payment->status === PaymentStatus::Paid
                            ? PaymentStatus::Refunded
                            : PaymentStatus::Failed,
                    ]);
                }
            }

            $order->update($updates);

            return $order->fresh(['items', 'payment']);
        });
    }
}
