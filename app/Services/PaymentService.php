<?php

namespace App\Services;

use App\Models\Order;
use Illuminate\Support\Str;

class PaymentService
{
    public function createPayment(Order $order): array
    {
        $gateway = config('payment.default_gateway', 'midtrans');

        return match ($gateway) {
            'xendit' => $this->createXenditPlaceholder($order),
            default => $this->createMidtransPlaceholder($order),
        };
    }

    public function dummyPaymentUrl(Order $order): string
    {
        return route('payments.dummy.show', $order->order_number);
    }

    private function createMidtransPlaceholder(Order $order): array
    {
        return [
            'gateway' => 'midtrans',
            'reference' => $this->reference('MIDTRANS', $order),
            'payment_url' => $this->dummyPaymentUrl($order),
        ];
    }

    private function createXenditPlaceholder(Order $order): array
    {
        return [
            'gateway' => 'xendit',
            'reference' => $this->reference('XENDIT', $order),
            'payment_url' => $this->dummyPaymentUrl($order),
        ];
    }

    private function reference(string $prefix, Order $order): string
    {
        return $prefix.'-'.$order->order_number.'-'.Str::upper(Str::random(8));
    }
}
