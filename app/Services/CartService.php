<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class CartService
{
    private const SESSION_KEY = 'freshmart_cart';

    /**
     * Get normalized cart lines with eager-loaded product + images.
     *
     * @return Collection<int, array{product: Product, quantity: int, line_total: int}>
     */
    public function items(?User $user = null): Collection
    {
        $user ??= Auth::user();

        if ($user !== null) {
            $cart = $user->cart()->with(['items.product.images', 'items.product.category'])->first();

            if ($cart === null) {
                return collect();
            }

            return $cart->items
                ->filter(fn(CartItem $item): bool => $item->product !== null && $item->product->is_active)
                ->map(fn(CartItem $item): array => [
                    'product' => $item->product,
                    'quantity' => $item->quantity,
                    'line_total' => $item->product->price * $item->quantity,
                ])
                ->values();
        }

        $sessionCart = session(self::SESSION_KEY, []);

        if ($sessionCart === []) {
            return collect();
        } else {
            $products = Product::query()
                ->active()
                ->with(['images', 'category'])
                ->whereIn('id', array_keys($sessionCart))
                ->get()
                ->keyBy('id');

            return collect($sessionCart)
                ->filter(fn(int $qty, int $productId): bool => $qty > 0 && $products->has($productId))
                ->map(function (int $qty, int $productId) use ($products): array {
                    /** @var Product $product */
                    $product = $products->get($productId);

                    return [
                        'product' => $product,
                        'quantity' => $qty,
                        'line_total' => $product->price * $qty,
                    ];
                })
                ->values();
        }

    }

    public function count(?User $user = null): int
    {
        $user ??= Auth::user();

        if ($user !== null) {
            $cartId = $user->cart()->value('id');

            return $cartId ? (int) CartItem::query()->where('cart_id', $cartId)->sum('quantity') : 0;
        }

        /** @var array<int, int> $sessionCart */
        $sessionCart = session(self::SESSION_KEY, []);

        return (int) array_sum($sessionCart);
    }

    public function subtotal(?User $user = null): int
    {
        return (int) $this->items($user)->sum('line_total');
    }

    /**
     * @throws ValidationException
     */
    public function add(Product $product, int $quantity = 1, ?User $user = null): void
    {
        $user ??= Auth::user();

        if (!$product->is_active || !$product->isInStock()) {
            throw ValidationException::withMessages([
                'quantity' => "{$product->name} is currently out of stock.",
            ]);
        }

        if ($user !== null) {
            $cart = Cart::query()->firstOrCreate(['user_id' => $user->id]);
            $existing = $cart->items()->where('product_id', $product->id)->first();
            $newQty = ($existing?->quantity ?? 0) + $quantity;

            if ($newQty > $product->stock) {
                throw ValidationException::withMessages([
                    'quantity' => "Only {$product->stock} {$product->unit->label()} of {$product->name} available in stock.",
                ]);
            }

            $cart->items()->updateOrCreate(
                ['product_id' => $product->id],
                ['quantity' => $newQty],
            );

            return;
        }

        /** @var array<int, int> $sessionCart */
        $sessionCart = session(self::SESSION_KEY, []);
        $newQty = ($sessionCart[$product->id] ?? 0) + $quantity;

        if ($newQty > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} {$product->unit->label()} of {$product->name} available in stock.",
            ]);
        }

        $sessionCart[$product->id] = $newQty;
        session([self::SESSION_KEY => $sessionCart]);
    }

    /**
     * @throws ValidationException
     */
    public function updateQuantity(Product $product, int $quantity, ?User $user = null): void
    {
        $user ??= Auth::user();

        if ($quantity <= 0) {
            $this->remove($product->id, $user);

            return;
        }

        if ($quantity > $product->stock) {
            throw ValidationException::withMessages([
                'quantity' => "Only {$product->stock} {$product->unit->label()} of {$product->name} available in stock.",
            ]);
        }

        if ($user !== null) {
            $cart = $user->cart;
            if ($cart !== null) {
                $cart->items()
                    ->where('product_id', $product->id)
                    ->update(['quantity' => $quantity]);
            }

            return;
        }

        /** @var array<int, int> $sessionCart */
        $sessionCart = session(self::SESSION_KEY, []);
        if (isset($sessionCart[$product->id])) {
            $sessionCart[$product->id] = $quantity;
            session([self::SESSION_KEY => $sessionCart]);
        }
    }

    public function remove(int $productId, ?User $user = null): void
    {
        $user ??= Auth::user();

        if ($user !== null) {
            $cart = $user->cart;
            if ($cart !== null) {
                $cart->items()->where('product_id', $productId)->delete();
            }

            return;
        }

        /** @var array<int, int> $sessionCart */
        $sessionCart = session(self::SESSION_KEY, []);
        unset($sessionCart[$productId]);
        session([self::SESSION_KEY => $sessionCart]);
    }

    public function clear(?User $user = null): void
    {
        $user ??= Auth::user();

        if ($user !== null) {
            $cart = $user->cart;
            if ($cart !== null) {
                $cart->items()->delete();
            }

            return;
        }

        session()->forget(self::SESSION_KEY);
    }

    /**
     * Merge any guest session cart items into the authenticated user's database cart.
     */
    public function mergeSessionIntoUser(User $user): void
    {
        /** @var array<int, int> $sessionCart */
        $sessionCart = session(self::SESSION_KEY, []);

        if ($sessionCart === []) {
            return;
        }

        $cart = Cart::query()->firstOrCreate(['user_id' => $user->id]);
        $products = Product::query()
            ->active()
            ->whereIn('id', array_keys($sessionCart))
            ->get()
            ->keyBy('id');

        foreach ($sessionCart as $productId => $qty) {
            /** @var ?Product $product */
            $product = $products->get($productId);
            if ($product === null || $product->stock <= 0) {
                continue;
            }

            $existing = $cart->items()->where('product_id', $product->id)->first();
            $mergedQty = min($product->stock, ($existing?->quantity ?? 0) + $qty);

            if ($mergedQty > 0) {
                $cart->items()->updateOrCreate(
                    ['product_id' => $product->id],
                    ['quantity' => $mergedQty],
                );
            }
        }

        session()->forget(self::SESSION_KEY);
    }
}
