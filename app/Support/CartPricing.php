<?php

namespace App\Support;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\Coupon;
use App\Models\User;
use Illuminate\Support\Collection;

class CartPricing
{
    public const COUPON_SESSION_KEY = 'cart_coupon_code';

    public const SHIPPING_FEE = 25000;

    public function cartFor(User $user): Cart
    {
        return Cart::query()->firstOrCreate(['user_id' => $user->id]);
    }

    public function itemPrice(CartItem $item): float
    {
        return (float) ($item->product->discount_price ?: $item->product->price);
    }

    /**
     * @param  Collection<int, CartItem>  $items
     */
    public function subtotal(Collection $items): float
    {
        return $items->sum(fn (CartItem $item): float => $this->itemPrice($item) * $item->quantity);
    }

    /**
     * @param  Collection<int, CartItem>  $items
     * @return array{
     *     subtotal: float,
     *     coupon: Coupon|null,
     *     couponCode: string,
     *     discount: float,
     *     couponMessage: string|null,
     *     couponIsValid: bool,
     *     shippingFee: int,
     *     grandTotal: float
     * }
     */
    public function totals(Collection $items, ?string $couponCode): array
    {
        $subtotal = $this->subtotal($items);
        $couponCode = strtoupper(trim((string) $couponCode));
        [$coupon, $discount, $couponMessage, $couponIsValid] = $this->resolveCoupon($couponCode, $subtotal);
        $shippingFee = $items->isEmpty() ? 0 : self::SHIPPING_FEE;

        return [
            'subtotal' => $subtotal,
            'coupon' => $coupon,
            'couponCode' => $couponCode,
            'discount' => $discount,
            'couponMessage' => $couponMessage,
            'couponIsValid' => $couponIsValid,
            'shippingFee' => $shippingFee,
            'grandTotal' => max(0, $subtotal - $discount + $shippingFee),
        ];
    }

    /**
     * @param  Collection<int, CartItem>  $items
     * @return array{subtotal: float, discount_total: float, coupon_code: string|null, shipping_fee: int, total_amount: float}
     */
    public function orderTotals(Collection $items, ?string $couponCode): array
    {
        $totals = $this->totals($items, $couponCode);

        return [
            'subtotal' => $totals['subtotal'],
            'discount_total' => $totals['discount'],
            'coupon_code' => $totals['couponIsValid'] ? $totals['couponCode'] : null,
            'shipping_fee' => $totals['shippingFee'],
            'total_amount' => $totals['grandTotal'],
        ];
    }

    /**
     * @return array{0: Coupon|null, 1: float, 2: string|null, 3: bool}
     */
    public function resolveCoupon(string $couponCode, float $subtotal): array
    {
        if ($couponCode === '' || $subtotal <= 0) {
            return [null, 0, null, false];
        }

        $coupon = Coupon::query()
            ->where('code', $couponCode)
            ->where('is_active', true)
            ->first();

        if (! $coupon) {
            return [null, 0, 'Coupon tidak ditemukan atau tidak aktif.', false];
        }

        if ($coupon->expired_at && $coupon->expired_at->isPast()) {
            return [$coupon, 0, 'Coupon sudah expired.', false];
        }

        if ($subtotal < (float) $coupon->minimum_purchase) {
            return [$coupon, 0, 'Minimum pembelian untuk coupon ini belum terpenuhi.', false];
        }

        $discount = $coupon->type === Coupon::TYPE_PERCENTAGE
            ? $subtotal * ((float) $coupon->value / 100)
            : (float) $coupon->value;

        if ($coupon->max_discount) {
            $discount = min($discount, (float) $coupon->max_discount);
        }

        return [$coupon, min($discount, $subtotal), 'Coupon berhasil diterapkan.', true];
    }
}
