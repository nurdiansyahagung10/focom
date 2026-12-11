<?php

namespace App\Http\Controllers\Store;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Services\OrderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Illuminate\View\View;

class OrderController extends Controller
{
    public function __construct(
        private readonly OrderService $orderService,
    ) {}

    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with(['items.product.images', 'payment'])
            ->latest('placed_at')
            ->paginate(10);

        return view('store.orders.index', [
            'orders' => $orders,
        ]);
    }

    public function show(Order $order): View
    {
        Gate::authorize('view', $order);

        $order->load(['items.product.images', 'payment', 'reviews']);

        return view('store.orders.show', [
            'order' => $order,
        ]);
    }

    public function cancel(Order $order): RedirectResponse
    {
        Gate::authorize('cancel', $order);

        $this->orderService->cancel($order);

        return redirect()
            ->route('orders.show', $order)
            ->with('success', "Order {$order->order_number} has been cancelled and stock restored.");
    }
}
