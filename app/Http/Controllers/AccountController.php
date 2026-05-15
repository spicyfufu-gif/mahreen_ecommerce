<?php

namespace App\Http\Controllers;

use App\Http\Requests\StoreAddressRequest;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class AccountController extends Controller
{
    public function index(Request $request): View
    {
        $user = $request->user()->loadCount(['orders', 'wishlists', 'addresses']);

        $latestOrders = $user->orders()
            ->latest()
            ->limit(3)
            ->get();

        $defaultAddress = $user->addresses()
            ->where('is_default', true)
            ->latest()
            ->first();

        return view('account.index', compact('user', 'latestOrders', 'defaultAddress'));
    }

    public function orders(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->latest()
            ->paginate(10);

        return view('account.orders.index', compact('orders'));
    }

    public function orderDetail(Request $request, string $orderNumber): View
    {
        $order = $request->user()
            ->orders()
            ->with(['items.product'])
            ->where('order_number', $orderNumber)
            ->firstOrFail();

        return view('account.orders.show', compact('order'));
    }

    public function wishlist(Request $request): View
    {
        $wishlists = $request->user()
            ->wishlists()
            ->with('product.category')
            ->latest()
            ->paginate(12);

        return view('account.wishlist', compact('wishlists'));
    }

    public function addresses(Request $request): View
    {
        $addresses = $request->user()
            ->addresses()
            ->orderByDesc('is_default')
            ->latest()
            ->get();

        return view('account.addresses', compact('addresses'));
    }

    public function storeAddress(StoreAddressRequest $request): RedirectResponse
    {
        $validated = $request->validated();

        $user = $request->user();
        $isDefault = $request->boolean('is_default') || $user->addresses()->doesntExist();

        if ($isDefault) {
            $user->addresses()->update(['is_default' => false]);
        }

        $user->addresses()->create([
            ...$validated,
            'is_default' => $isDefault,
        ]);

        return redirect()
            ->route('account.addresses')
            ->with('status', 'Alamat berhasil disimpan.');
    }
}
