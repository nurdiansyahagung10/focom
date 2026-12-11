<?php

namespace App\Http\Controllers\Store;

use App\Enums\ShippingMethod;
use App\Http\Controllers\Controller;
use App\Http\Requests\Store\AddToCartRequest;
use App\Http\Requests\Store\UpdateCartItemRequest;
use App\Models\Product;
use App\Services\CartService;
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

    public function store(AddToCartRequest $request): RedirectResponse
    {
        $product = Product::query()->findOrFail($request->integer('product_id'));

        $this->cartService->add($product, $request->integer('quantity'));

        return back()->with('success', "{$product->name} added to your shopping cart.");
    }

    public function update(UpdateCartItemRequest $request, Product $product): RedirectResponse
    {
        $this->cartService->updateQuantity($product, $request->integer('quantity'));

        return redirect()
            ->route('cart.index')
            ->with('success', 'Cart updated.');
    }

    public function destroy(Product $product): RedirectResponse
    {
        $this->cartService->remove($product->id);

        return redirect()
            ->route('cart.index')
            ->with('success', "{$product->name} removed from cart.");
    }
}
