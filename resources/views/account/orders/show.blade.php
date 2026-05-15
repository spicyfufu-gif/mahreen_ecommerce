<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Order Detail</p>
                <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">{{ $order->order_number }}</h1>
                <p class="mt-1 text-sm text-mahreen-text/60">Detail pesanan dan ringkasan pembayaran.</p>
            </div>
            <a href="{{ route('account.orders.index') }}" class="mahreen-button-outline px-5 py-2">Back to Orders</a>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
        $address = $order->shipping_address ?? [];
    @endphp

    <div class="py-10">
        <div class="mahreen-container grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
            @include('account.partials.nav')

            <div class="grid gap-6">
                <section class="rounded-2xl border border-mahreen-secondary bg-white p-6 shadow-sm">
                    <div class="grid gap-4 md:grid-cols-3">
                        <div>
                            <p class="text-sm text-mahreen-text/55">Order Number</p>
                            <p class="mt-2 font-bold text-mahreen-text">{{ $order->order_number }}</p>
                        </div>
                        <div>
                            <p class="text-sm text-mahreen-text/55">Order Status</p>
                            <div class="mt-2"><x-badge variant="soft">{{ $order->order_status }}</x-badge></div>
                        </div>
                        <div>
                            <p class="text-sm text-mahreen-text/55">Payment Status</p>
                            <div class="mt-2"><x-badge variant="gold">{{ $order->payment_status }}</x-badge></div>
                        </div>
                    </div>
                </section>

                <section class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_22rem]">
                    <div class="rounded-2xl border border-mahreen-secondary bg-white p-4 shadow-sm sm:p-6">
                        <h2 class="text-xl font-bold text-mahreen-text">Item Pesanan</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach ($order->items as $item)
                                <div class="grid gap-3 rounded-xl border border-mahreen-secondary p-4 sm:grid-cols-[1fr_auto] sm:items-center">
                                    <div>
                                        <p class="font-bold text-mahreen-text">{{ $item->product_name }}</p>
                                        <p class="mt-1 text-sm text-mahreen-text/55">
                                            Size {{ $item->variant_size ?: '-' }} · {{ $item->variant_color ?: '-' }} · Qty {{ $item->quantity }}
                                        </p>
                                    </div>
                                    <div class="sm:text-right">
                                        <p class="text-sm text-mahreen-text/55">{{ $formatCurrency((float) $item->price) }}</p>
                                        <p class="mt-1 font-extrabold text-mahreen-text">{{ $formatCurrency((float) $item->subtotal) }}</p>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>

                    <aside class="grid gap-6">
                        <div class="rounded-2xl border border-mahreen-secondary bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-bold text-mahreen-text">Shipping Address</h2>
                            <p class="mt-4 text-sm leading-7 text-mahreen-text/65">
                                {{ data_get($address, 'receiver_name', '-') }}<br>
                                {{ data_get($address, 'phone', '-') }}<br>
                                {{ data_get($address, 'full_address', '-') }}<br>
                                {{ data_get($address, 'district', '-') }}, {{ data_get($address, 'city', '-') }}<br>
                                {{ data_get($address, 'province', '-') }} {{ data_get($address, 'postal_code', '') }}
                            </p>
                        </div>

                        <div class="rounded-2xl border border-mahreen-secondary bg-white p-6 shadow-sm">
                            <h2 class="text-lg font-bold text-mahreen-text">Payment Summary</h2>
                            <div class="mt-5 grid gap-3 text-sm">
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Subtotal</span>
                                    <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $order->subtotal) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Discount {{ $order->coupon_code ?: '' }}</span>
                                    <span class="font-bold text-mahreen-primary">-{{ $formatCurrency((float) $order->discount_total) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Shipping Fee</span>
                                    <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $order->shipping_fee) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Payment Method</span>
                                    <span class="font-bold text-mahreen-text">{{ str_replace('_', ' ', ucfirst($order->payment_method ?: '-')) }}</span>
                                </div>
                            </div>
                            <div class="mt-6 flex items-end justify-between gap-4 border-t border-mahreen-secondary pt-6">
                                <span class="text-sm font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Grand Total</span>
                                <span class="text-2xl font-extrabold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</span>
                            </div>
                        </div>
                    </aside>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
