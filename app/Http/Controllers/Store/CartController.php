<?php

namespace App\Http\Controllers\Store;

use App\Enums\ShippingMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddToCartRequest;
use App\Http\Requests\Store\UpdateCartItemRequest;
use App\Models\Product;
use App\Services\CartService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(
        private readonly CartService $cartService,
    ) {}

    public function index(): View
    {
        $items = $this->cartService->items();
        $subtotal = (int) $items->sum('line_total');
        $estimatedShipping = $items->isNotEmpty() ? ShippingMethod::Regular->cost() : 0;

        return view('store.cart.index', [
            'items' => $items,
            'subtotal' => $subtotal,
            'estimatedShipping' => $estimatedShipping,
            'grandTotal' => $subtotal + $estimatedShipping,
        ]);
    }

    public function store(AddToCartRequest $request): RedirectResponse|JsonResponse
    {
        $product = Product::query()->findOrFail($request->integer('product_id'));

        $this->cartService->add($product, $request->integer('quantity'));

        $message = "{$product->name} ditambahkan ke keranjang.";

        if ($request->expectsJson()) {
            return response()->json([
                'message' => $message,
                'cart_count' => $this->cartService->count(),
                'cart_url' => route('cart.index'),
                'product' => [
                    'name' => $product->name,
                    'image' => $product->primaryImageUrl(),
                ],
            ]);
        }

        return back()->with('success', $message);
    }

    public function update(UpdateCartItemRequest $request, Product $product): RedirectResponse
    {
        $this->cartService->updateQuantity($product, $request->integer('quantity'));

        return redirect()
            ->route('cart.index')
            ->with('success', 'Keranjang berhasil diperbarui.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cartService->remove($product->id);

        return redirect()
            ->route('cart.index')
            ->with('success', "{$product->name} dihapus dari keranjang.");
    }
}
