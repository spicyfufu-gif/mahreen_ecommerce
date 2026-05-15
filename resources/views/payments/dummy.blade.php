<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Dummy Payment</p>
                <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Simulasi pembayaran</h1>
                <p class="mt-1 text-sm text-mahreen-text/60">Halaman ini adalah placeholder sebelum gateway asli diaktifkan.</p>
            </div>
            <a href="{{ route('checkout.success', $order->order_number) }}" class="mahreen-button-outline px-5 py-2">Kembali ke Order</a>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="mahreen-container">
            <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_22rem]">
                <section class="rounded-[1.5rem] border border-mahreen-secondary bg-white p-6 shadow-sm">
                    <x-badge variant="gold">{{ $order->payment_status }}</x-badge>
                    <h2 class="mt-5 text-3xl font-extrabold text-mahreen-text">{{ $order->order_number }}</h2>
                    <p class="mt-3 max-w-2xl text-sm leading-6 text-mahreen-text/65">
                        Ini URL pembayaran dummy untuk menguji flow checkout payment gateway. Saat integrasi Midtrans atau Xendit asli sudah aktif,
                        halaman ini dapat diganti dengan redirect ke Snap URL, invoice URL, atau checkout URL dari provider.
                    </p>

                    <dl class="mt-6 grid gap-4 text-sm sm:grid-cols-2">
                        <div class="rounded-2xl bg-mahreen-bg p-4">
                            <dt class="text-mahreen-text/55">Payment Reference</dt>
                            <dd class="mt-1 break-all font-bold text-mahreen-text">{{ $order->payment_reference ?: '-' }}</dd>
                        </div>
                        <div class="rounded-2xl bg-mahreen-bg p-4">
                            <dt class="text-mahreen-text/55">Gateway</dt>
                            <dd class="mt-1 font-bold text-mahreen-text">{{ str_replace('_', ' ', ucfirst($order->payment_method ?: '-')) }}</dd>
                        </div>
                        <div class="rounded-2xl bg-mahreen-bg p-4">
                            <dt class="text-mahreen-text/55">Total Pembayaran</dt>
                            <dd class="mt-1 font-bold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</dd>
                        </div>
                        <div class="rounded-2xl bg-mahreen-bg p-4">
                            <dt class="text-mahreen-text/55">Dummy URL</dt>
                            <dd class="mt-1 break-all font-bold text-mahreen-text">{{ $paymentUrl }}</dd>
                        </div>
                    </dl>

                    <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <a href="{{ route('checkout.success', $order->order_number) }}" class="mahreen-button min-h-12 px-6">Saya sudah bayar dummy</a>
                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="mahreen-button-outline min-h-12 px-6">Detail Order</a>
                    </div>
                </section>

                <aside class="rounded-[1.5rem] border border-mahreen-secondary bg-white p-6 shadow-sm lg:self-start">
                    <h2 class="text-xl font-bold text-mahreen-text">Ringkasan</h2>
                    <div class="mt-5 divide-y divide-mahreen-secondary">
                        @foreach ($order->items as $item)
                            <div class="py-4 first:pt-0">
                                <p class="font-bold text-mahreen-text">{{ $item->product_name }}</p>
                                <p class="mt-1 text-sm text-mahreen-text/58">Size {{ $item->variant_size }} - {{ $item->variant_color }} x {{ $item->quantity }}</p>
                                <p class="mt-2 text-sm font-bold text-mahreen-text">{{ $formatCurrency((float) $item->subtotal) }}</p>
                            </div>
                        @endforeach
                    </div>
                    <div class="mt-6 flex items-end justify-between gap-4 border-t border-mahreen-secondary pt-6">
                        <span class="text-sm font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Grand Total</span>
                        <span class="text-2xl font-extrabold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</span>
                    </div>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
