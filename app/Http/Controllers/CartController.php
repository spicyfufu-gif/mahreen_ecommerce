<?php

namespace App\Http\Controllers;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Support\CartPricing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function __construct(private readonly CartPricing $pricing) {}

    public function index(Request $request): View
    {
        $cart = $this->pricing->cartFor($request->user())
            ->load(['items.product.category', 'items.variant']);

        $items = $cart->items
            ->filter(fn (CartItem $item): bool => $item->product !== null && $item->variant !== null);

        $totals = $this->pricing->totals(
            $items,
            $request->session()->get(CartPricing::COUPON_SESSION_KEY),
        );

        return view('cart.index', [
            'cart' => $cart,
            'items' => $items,
            ...$totals,
        ]);
    }

    public function add(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'product_id' => ['required', 'integer', 'exists:products,id'],
            'size' => ['required', 'string', 'max:40'],
            'color' => ['required', 'string', 'max:80'],
            'quantity' => ['required', 'integer', 'min:1'],
        ], [
            'size.required' => 'Pilih size terlebih dahulu.',
            'color.required' => 'Pilih warna terlebih dahulu.',
            'quantity.min' => 'Quantity minimal 1.',
        ]);

        $product = Product::query()
            ->whereKey($validated['product_id'])
            ->where('is_active', true)
            ->firstOrFail();

        $variant = $this->variantFor($product, $validated['size'], $validated['color']);

        if (! $variant) {
            return back()
                ->withInput()
                ->withErrors(['variant' => 'Kombinasi size dan warna tidak tersedia.']);
        }

        $cart = $this->pricing->cartFor($request->user());
        $cartItem = $this->cartItemFor($cart, $product, $variant);
        $newQuantity = ($cartItem?->quantity ?? 0) + $validated['quantity'];

        if ($error = $this->stockError($variant, $newQuantity, $cartItem?->quantity ?? 0)) {
            return back()->withInput()->withErrors(['quantity' => $error]);
        }

        $cart->items()->updateOrCreate(
            [
                'product_id' => $product->id,
                'product_variant_id' => $variant->id,
            ],
            ['quantity' => $newQuantity],
        );

        return redirect()
            ->route('cart.index')
            ->with('status', 'Produk berhasil ditambahkan ke cart.');
    }

    public function update(Request $request, CartItem $id): RedirectResponse
    {
        $cartItem = $this->ownedCartItem($request, $id);

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1'],
        ]);

        if ($error = $this->stockError($cartItem->variant, $validated['quantity'])) {
            return back()->withErrors(['quantity_'.$cartItem->id => $error]);
        }

        $cartItem->update(['quantity' => $validated['quantity']]);

        return back()->with('status', 'Quantity cart berhasil diperbarui.');
    }

    public function destroy(Request $request, CartItem $id): RedirectResponse
    {
        $cartItem = $this->ownedCartItem($request, $id);

        $cartItem->delete();

        return back()->with('status', 'Produk berhasil dihapus dari cart.');
    }

    public function applyCoupon(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'coupon_code' => ['required', 'string', 'max:80'],
        ], [
            'coupon_code.required' => 'Masukkan coupon code terlebih dahulu.',
        ]);

        $cart = $this->pricing->cartFor($request->user())
            ->load(['items.product', 'items.variant']);

        $items = $cart->items
            ->filter(fn (CartItem $item): bool => $item->product !== null && $item->variant !== null);

        $couponCode = strtoupper(trim($validated['coupon_code']));
        $subtotal = $this->pricing->subtotal($items);
        [, , $message, $isValid] = $this->pricing->resolveCoupon($couponCode, $subtotal);

        if (! $isValid) {
            $request->session()->forget(CartPricing::COUPON_SESSION_KEY);

            return back()
                ->withInput()
                ->withErrors(['coupon_code' => $message ?: 'Coupon tidak dapat diterapkan.']);
        }

        $request->session()->put(CartPricing::COUPON_SESSION_KEY, $couponCode);

        return back()->with('status', $message ?: 'Coupon berhasil diterapkan.');
    }

    public function removeCoupon(Request $request): RedirectResponse
    {
        $request->session()->forget(CartPricing::COUPON_SESSION_KEY);

        return back()->with('status', 'Coupon berhasil dihapus.');
    }

    private function cartItemFor(Cart $cart, Product $product, ProductVariant $variant): ?CartItem
    {
        return $cart->items()
            ->where('product_id', $product->id)
            ->where('product_variant_id', $variant->id)
            ->first();
    }

    private function ownedCartItem(Request $request, CartItem $cartItem): CartItem
    {
        $cartItem->loadMissing(['cart', 'variant', 'product']);

        abort_unless($cartItem->cart?->user_id === $request->user()->id, 404);
        abort_unless($cartItem->product && $cartItem->variant, 404);

        return $cartItem;
    }

    private function variantFor(Product $product, string $size, string $color): ?ProductVariant
    {
        return $product->variants()
            ->where('size', $size)
            ->where('color', $color)
            ->first();
    }

    private function stockError(ProductVariant $variant, int $quantity, int $existingQuantity = 0): ?string
    {
        if ($variant->stock < 1) {
            return 'Stok untuk varian ini sedang habis.';
        }

        if ($quantity > $variant->stock) {
            return $existingQuantity > 0
                ? 'Quantity di cart akan melebihi stok tersedia.'
                : 'Quantity melebihi stok tersedia.';
        }

        return null;
    }
}
