<?php

namespace App\Http\Controllers;

use App\Http\Requests\CheckoutRequest;
use App\Models\CartItem;
use App\Models\Order;
use App\Services\PaymentService;
use App\Support\CartPricing;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Throwable;

class CheckoutController extends Controller
{
    public function __construct(
        private readonly CartPricing $pricing,
        private readonly PaymentService $payments,
    ) {}

    public function index(Request $request): View|RedirectResponse
    {
        [$items, $totals] = $this->checkoutData($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Cart masih kosong.');
        }

        return view('checkout.index', [
            'items' => $items,
            ...$totals,
        ]);
    }

    /**
     * @throws Throwable
     */
    public function store(CheckoutRequest $request): RedirectResponse
    {
        [$items, $totals] = $this->checkoutData($request);

        if ($items->isEmpty()) {
            return redirect()->route('cart.index')->with('status', 'Cart masih kosong.');
        }

        $validated = $request->validated();

        $order = DB::transaction(function () use ($request, $items, $totals, $validated): Order {
            $lockedVariants = [];

            foreach ($items as $item) {
                $variant = $item->variant()->lockForUpdate()->firstOrFail();

                if ($variant->stock < $item->quantity) {
                    abort(422, 'Stok '.$item->product->name.' tidak mencukupi.');
                }

                $lockedVariants[$item->product_variant_id] = $variant;
            }

            $order = Order::query()->create([
                'user_id' => $request->user()->id,
                'order_number' => $this->generateOrderNumber(),
                'subtotal' => $totals['subtotal'],
                'discount_total' => $totals['discount'],
                'coupon_code' => $totals['couponIsValid'] ? $totals['couponCode'] : null,
                'shipping_fee' => $totals['shippingFee'],
                'total_amount' => $totals['grandTotal'],
                'payment_method' => $validated['payment_method'],
                'payment_status' => $validated['payment_method'] === 'bank_transfer' ? 'unpaid' : 'pending',
                'order_status' => 'pending',
                'shipping_address' => [
                    'receiver_name' => $validated['receiver_name'],
                    'phone' => $validated['phone'],
                    'email' => $validated['email'],
                    'province' => $validated['province'],
                    'city' => $validated['city'],
                    'district' => $validated['district'],
                    'postal_code' => $validated['postal_code'],
                    'full_address' => $validated['full_address'],
                ],
                'notes' => $validated['notes'] ?? null,
            ]);

            $payment = $validated['payment_method'] === 'payment_gateway'
                ? $this->payments->createPayment($order)
                : null;

            if ($payment !== null) {
                $order->forceFill([
                    'payment_reference' => $payment['reference'],
                ])->save();
            }

            foreach ($items as $item) {
                $price = $this->pricing->itemPrice($item);

                $order->items()->create([
                    'product_id' => $item->product_id,
                    'product_variant_id' => $item->product_variant_id,
                    'product_name' => $item->product->name,
                    'variant_size' => $item->variant->size,
                    'variant_color' => $item->variant->color,
                    'price' => $price,
                    'quantity' => $item->quantity,
                    'subtotal' => $price * $item->quantity,
                ]);

                $variant = $lockedVariants[$item->product_variant_id];
                $variant->stock -= $item->quantity;
                $variant->save();
            }

            $request->user()->cart?->items()->delete();
            $request->session()->forget(CartPricing::COUPON_SESSION_KEY);

            return $order;
        });

        if ($order->payment_method === 'payment_gateway') {
            return redirect($this->payments->dummyPaymentUrl($order));
        }

        return redirect()->route('checkout.success', $order->order_number);
    }

    public function success(Request $request, string $orderNumber): View
    {
        $order = Order::query()
            ->with('items')
            ->where('user_id', $request->user()->id)
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        $paymentUrl = $order->payment_method === 'payment_gateway'
            ? $this->payments->dummyPaymentUrl($order)
            : null;

        return view('checkout.success', compact('order', 'paymentUrl'));
    }

    private function checkoutData(Request $request): array
    {
        $cart = $this->pricing->cartFor($request->user())
            ->load(['items.product.category', 'items.variant']);

        $items = $cart->items
            ->filter(fn (CartItem $item): bool => $item->product !== null && $item->variant !== null);

        $totals = $this->pricing->totals(
            $items,
            $request->session()->get(CartPricing::COUPON_SESSION_KEY),
        );

        return [$items, $totals];
    }

    private function generateOrderNumber(): string
    {
        do {
            $orderNumber = 'MHR-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (Order::query()->where('order_number', $orderNumber)->exists());

        return $orderNumber;
    }

}
