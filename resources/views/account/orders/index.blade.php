<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Order History</p>
            <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Pesanan Saya</h1>
            <p class="mt-1 text-sm text-mahreen-text/60">Lihat status dan detail transaksi Mahreen kamu.</p>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="mahreen-container grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
            @include('account.partials.nav')

            <section class="mahreen-card p-4 sm:p-6">
                <div class="grid gap-3">
                    @forelse ($orders as $order)
                        <a href="{{ route('account.orders.show', $order->order_number) }}" class="grid gap-4 rounded-xl border border-mahreen-secondary p-4 transition duration-300 hover:-translate-y-0.5 hover:border-mahreen-primary hover:bg-mahreen-bg md:grid-cols-[1fr_auto] md:items-center">
                            <div>
                                <div class="flex flex-wrap items-center gap-2">
                                    <p class="font-bold text-mahreen-text">{{ $order->order_number }}</p>
                                    <x-badge variant="soft">{{ $order->order_status }}</x-badge>
                                    <x-badge variant="gold">{{ $order->payment_status }}</x-badge>
                                </div>
                                <p class="mt-2 text-sm text-mahreen-text/55">{{ $order->created_at->format('d M Y H:i') }} · {{ str_replace('_', ' ', ucfirst($order->payment_method ?: '-')) }}</p>
                            </div>
                            <div class="md:text-right">
                                <p class="text-sm text-mahreen-text/55">Grand Total</p>
                                <p class="mt-1 text-lg font-extrabold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</p>
                            </div>
                        </a>
                    @empty
                        <x-empty-state title="Belum ada pesanan" description="Pesanan kamu akan tampil setelah checkout berhasil." action="Mulai Belanja" :href="route('shop.index')" />
                    @endforelse
                </div>

                <div class="mt-6">
                    {{ $orders->links() }}
                </div>
            </section>
        </div>
    </div>
</x-app-layout>
