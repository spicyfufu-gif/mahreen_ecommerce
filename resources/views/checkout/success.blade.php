<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Checkout Success</p>
            <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Order berhasil dibuat</h1>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="mahreen-container">
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">
                <section class="rounded-[1.5rem] border border-mahreen-secondary bg-white p-6 shadow-sm">
                    <x-badge variant="gold">{{ $order->payment_status }}</x-badge>
                    <h2 class="mt-5 text-3xl font-extrabold text-mahreen-text">{{ $order->order_number }}</h2>
                    <p class="mt-3 text-sm leading-7 text-mahreen-text/62">
                        Terima kasih sudah berbelanja di Mahreen. Detail order tersimpan dan stok produk sudah diperbarui.
                    </p>
                    <dl class="mt-6 grid gap-3 rounded-2xl bg-mahreen-bg p-4 text-sm sm:grid-cols-3">
                        <div>
                            <dt class="text-mahreen-text/55">Order Number</dt>
                            <dd class="mt-1 font-bold text-mahreen-text">{{ $order->order_number }}</dd>
                        </div>
                        <div>
                            <dt class="text-mahreen-text/55">Total Pembayaran</dt>
                            <dd class="mt-1 font-bold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</dd>
                        </div>
                        <div>
                            <dt class="text-mahreen-text/55">Payment Method</dt>
                            <dd class="mt-1 font-bold text-mahreen-text">{{ str_replace('_', ' ', ucfirst($order->payment_method ?: '-')) }}</dd>
                        </div>
                        @if ($order->payment_reference)
                            <div>
                                <dt class="text-mahreen-text/55">Payment Reference</dt>
                                <dd class="mt-1 break-all font-bold text-mahreen-text">{{ $order->payment_reference }}</dd>
                            </div>
                        @endif
                    </dl>

                    @if ($paymentUrl)
                        <a href="{{ $paymentUrl }}" class="mahreen-button mt-6">Open Payment URL</a>
                    @else
                        <div class="mt-6 rounded-2xl bg-mahreen-bg p-4 text-sm leading-6 text-mahreen-text/65">
                            Silakan transfer sesuai instruksi admin. Status pembayaran order ini adalah unpaid.
                        </div>
                    @endif

                    <a href="{{ route('account.orders.show', $order->order_number) }}" class="mahreen-button-outline mt-4">Lihat Detail Order</a>
                </section>

                <aside class="rounded-[1.5rem] border border-mahreen-secondary bg-white p-6 shadow-sm lg:self-start">
                    <h2 class="text-xl font-bold text-mahreen-text">Summary</h2>
                    <div class="mt-5 space-y-3 text-sm">
                        <div class="flex justify-between gap-4">
                            <span class="text-mahreen-text/62">Subtotal</span>
                            <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $order->subtotal) }}</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-mahreen-text/62">Discount {{ $order->coupon_code ?: '-' }}</span>
                            <span class="font-bold text-mahreen-primary">-{{ $formatCurrency((float) $order->discount_total) }}</span>
                        </div>
                        <div class="flex justify-between gap-4">
                            <span class="text-mahreen-text/62">Shipping</span>
                            <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $order->shipping_fee) }}</span>
                        </div>
                    </div>
                    <div class="mt-6 flex items-end justify-between gap-4 border-t border-mahreen-secondary pt-6">
                        <span class="text-sm font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Total</span>
                        <span class="text-2xl font-extrabold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</span>
                    </div>
                    <div class="mt-6 grid gap-3">
                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="mahreen-button w-full px-5 py-3">Detail Order</a>
                        <a href="{{ route('shop.index') }}" class="mahreen-button-outline w-full px-5 py-3">Back to Shop</a>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
