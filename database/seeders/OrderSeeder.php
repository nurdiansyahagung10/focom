<?php

namespace Database\Seeders;

use App\Enums\OrderStatus;
use App\Enums\PaymentMethod;
use App\Enums\PaymentStatus;
use App\Enums\ShippingMethod;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Illuminate\Database\Seeder;

class OrderSeeder extends Seeder
{
    /**
     * Seed 12 realistic dummy orders across dummy buyers for order history, analytics, and future verified reviews.
     */
    public function run(): void
    {
        $buyers = User::query()
            ->with('addresses')
            ->whereIn('email', [
                'buyer@freshmart.test',
                'customer@freshmart.test',
                'ayu@freshmart.test',
                'nadia@freshmart.test',
                'dimas@freshmart.test',
                'putri@freshmart.test',
            ])
            ->get()
            ->keyBy('email');

        $products = Product::query()->get()->keyBy('slug');

        if ($buyers->isEmpty() || $products->isEmpty()) {
            return;
        }

        $blueprints = [
            ['code' => 'FM-SEED-0001', 'buyer' => 'buyer@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 95, 'ship' => ShippingMethod::SameDay, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['harumanis-mango', 2], ['lembang-highland-strawberries', 1]]],
            ['code' => 'FM-SEED-0002', 'buyer' => 'buyer@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 42, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::CashOnDelivery, 'lines' => [['sweet-fuji-apples', 2], ['valencia-sweet-oranges', 2]]],
            ['code' => 'FM-SEED-0003', 'buyer' => 'buyer@freshmart.test', 'status' => OrderStatus::Shipped, 'days_ago' => 2, 'ship' => ShippingMethod::Instant, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['autumn-crisp-seedless-grapes', 1], ['golden-sweet-pears', 2]]],
            ['code' => 'FM-SEED-0004', 'buyer' => 'customer@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 78, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['red-dragon-fruit', 2], ['cavendish-sunpride-banana', 2]]],
            ['code' => 'FM-SEED-0005', 'buyer' => 'customer@freshmart.test', 'status' => OrderStatus::Processing, 'days_ago' => 1, 'ship' => ShippingMethod::SameDay, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['santang-honey-mandarins', 2], ['honey-pineapple-subang', 1]]],
            ['code' => 'FM-SEED-0006', 'buyer' => 'ayu@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 60, 'ship' => ShippingMethod::SameDay, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['harumanis-mango', 3], ['japanese-rock-melon', 1]]],
            ['code' => 'FM-SEED-0007', 'buyer' => 'nadia@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 35, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::CashOnDelivery, 'lines' => [['lembang-highland-strawberries', 2], ['jumbo-fresh-blueberries', 1]]],
            ['code' => 'FM-SEED-0008', 'buyer' => 'dimas@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 22, 'ship' => ShippingMethod::SameDay, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['sweet-fuji-apples', 3], ['malang-green-apples', 2]]],
            ['code' => 'FM-SEED-0009', 'buyer' => 'putri@freshmart.test', 'status' => OrderStatus::Delivered, 'days_ago' => 12, 'ship' => ShippingMethod::Instant, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['mixed-berry-breakfast-box', 1], ['valencia-sweet-oranges', 2]]],
            ['code' => 'FM-SEED-0010', 'buyer' => 'ayu@freshmart.test', 'status' => OrderStatus::Shipped, 'days_ago' => 3, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::SimulatedTransfer, 'lines' => [['seedless-red-watermelon', 1], ['california-sweet-papaya', 2]]],
            ['code' => 'FM-SEED-0011', 'buyer' => 'buyer@freshmart.test', 'status' => OrderStatus::Pending, 'days_ago' => 0, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::CashOnDelivery, 'lines' => [['sunkist-navel-oranges', 1], ['california-yellow-lemons', 1]]],
            ['code' => 'FM-SEED-0012', 'buyer' => 'dimas@freshmart.test', 'status' => OrderStatus::Cancelled, 'days_ago' => 15, 'ship' => ShippingMethod::Regular, 'pay' => PaymentMethod::CashOnDelivery, 'lines' => [['packham-green-pears', 1]]],
        ];

        foreach ($blueprints as $bp) {
            if (Order::query()->where('order_number', $bp['code'])->exists()) {
                continue;
            }

            /** @var ?User $buyer */
            $buyer = $buyers->get($bp['buyer']);
            if ($buyer === null) {
                continue;
            }

            $address = $buyer->addresses->first();
            $snapshot = $address !== null
                ? $address->toOrderSnapshot()
                : [
                    'label' => 'Home',
                    'recipient_name' => $buyer->name,
                    'phone' => $buyer->phone ?? '081234567890',
                    'address_line' => 'Jl. Merdeka No. 10',
                    'city' => 'Jakarta Selatan',
                    'province' => 'DKI Jakarta',
                    'postal_code' => '12730',
                ];

            $subtotal = 0;
            $prepared = [];
            foreach ($bp['lines'] as [$slug, $qty]) {
                /** @var ?Product $product */
                $product = $products->get($slug);
                if ($product === null) {
                    continue;
                }
                $lineTotal = $product->price * $qty;
                $subtotal += $lineTotal;
                $prepared[] = [$product, $qty, $lineTotal];
            }

            if ($prepared === []) {
                continue;
            }

            /** @var ShippingMethod $ship */
            $ship = $bp['ship'];
            /** @var OrderStatus $status */
            $status = $bp['status'];
            /** @var PaymentMethod $pay */
            $pay = $bp['pay'];

            $placedAt = now()->subDays($bp['days_ago']);
            $shippingCost = $ship->cost();
            $total = $subtotal + $shippingCost;

            $order = Order::query()->create([
                'order_number' => $bp['code'],
                'user_id' => $buyer->id,
                'status' => $status,
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'total' => $total,
                'shipping_method' => $ship,
                'shipping_recipient' => $snapshot['recipient_name'],
                'shipping_phone' => $snapshot['phone'],
                'shipping_address_snapshot' => $snapshot,
                'placed_at' => $placedAt,
                'delivered_at' => $status === OrderStatus::Delivered ? $placedAt->copy()->addDay() : null,
                'cancelled_at' => $status === OrderStatus::Cancelled ? $placedAt->copy()->addHours(2) : null,
            ]);

            foreach ($prepared as [$product, $qty, $lineTotal]) {
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_name_snapshot' => $product->name,
                    'unit_snapshot' => $product->unit->value,
                    'unit_price' => $product->price,
                    'quantity' => $qty,
                    'line_total' => $lineTotal,
                ]);
            }

            $paymentStatus = match (true) {
                $status === OrderStatus::Cancelled => PaymentStatus::Failed,
                $status === OrderStatus::Delivered => PaymentStatus::Paid,
                $pay === PaymentMethod::SimulatedTransfer => PaymentStatus::Paid,
                default => PaymentStatus::Pending,
            };

            $order->payment()->create([
                'method' => $pay,
                'status' => $paymentStatus,
                'amount' => $total,
                'gateway_name' => $pay === PaymentMethod::SimulatedTransfer ? 'simulated_gateway' : 'cod',
                'gateway_reference' => $pay === PaymentMethod::SimulatedTransfer ? 'SIM-'.$bp['code'] : null,
                'paid_at' => $paymentStatus === PaymentStatus::Paid ? $placedAt : null,
            ]);
        }
    }
}
