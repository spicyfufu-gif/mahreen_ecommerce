<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\PaymentService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class PaymentController extends Controller
{
    public function __construct(private readonly PaymentService $payments) {}

    public function dummy(Request $request, string $orderNumber): View
    {
        $order = Order::query()
            ->with('items')
            ->where('user_id', $request->user()->id)
            ->where('order_number', $orderNumber)
            ->where('payment_method', 'payment_gateway')
            ->firstOrFail();

        return view('payments.dummy', [
            'order' => $order,
            'paymentUrl' => $this->payments->dummyPaymentUrl($order),
        ]);
    }
}
