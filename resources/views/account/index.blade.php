<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Customer Account</p>
                <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Hi, {{ $user->name }}</h1>
                <p class="mt-1 text-sm text-mahreen-text/60">Kelola pesanan, wishlist, dan alamat pengiriman kamu.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="mahreen-button px-5 py-2">Continue Shopping</a>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="mahreen-container grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
            @include('account.partials.nav')

            <div class="grid gap-6">
                <section class="mahreen-card p-6">
                    <div class="grid gap-5 md:grid-cols-[minmax(0,1.3fr)_minmax(18rem,0.7fr)]">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">Profile</p>
                            <h2 class="mt-3 text-xl font-bold text-mahreen-text">{{ $user->name }}</h2>
                            <div class="mt-4 grid gap-3 text-sm text-mahreen-text/65 sm:grid-cols-2">
                                <p><span class="font-semibold text-mahreen-text">Email:</span> {{ $user->email }}</p>
                                <p><span class="font-semibold text-mahreen-text">Phone:</span> {{ $user->phone ?: '-' }}</p>
                                <p><span class="font-semibold text-mahreen-text">Member since:</span> {{ $user->created_at->format('d M Y') }}</p>
                                <p><span class="font-semibold text-mahreen-text">Role:</span> {{ ucfirst($user->role) }}</p>
                            </div>
                        </div>

                        <div class="rounded-2xl bg-mahreen-bg p-5 ring-1 ring-mahreen-secondary/70">
                            <p class="text-sm font-bold text-mahreen-text">Default address</p>
                            @if ($defaultAddress)
                                <p class="mt-3 text-sm leading-6 text-mahreen-text/65">
                                    {{ $defaultAddress->receiver_name }}<br>
                                    {{ $defaultAddress->phone }}<br>
                                    {{ $defaultAddress->full_address }}, {{ $defaultAddress->district }}, {{ $defaultAddress->city }}
                                </p>
                            @else
                                <p class="mt-3 text-sm leading-6 text-mahreen-text/60">Belum ada alamat tersimpan.</p>
                            @endif
                            <a href="{{ route('account.addresses') }}" class="mahreen-button-outline mt-5 px-4 py-2">Manage Address</a>
                        </div>
                    </div>
                </section>

                <section class="grid gap-4 sm:grid-cols-3">
                    @foreach ([['Orders', $user->orders_count], ['Wishlist', $user->wishlists_count], ['Addresses', $user->addresses_count]] as [$label, $count])
                        <div class="mahreen-card p-5">
                            <p class="text-sm font-semibold text-mahreen-text/55">{{ $label }}</p>
                            <p class="mt-3 text-3xl font-extrabold text-mahreen-text">{{ $count }}</p>
                        </div>
                    @endforeach
                </section>

                <section class="mahreen-card p-6">
                    <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">Latest Orders</p>
                            <h2 class="mt-2 text-xl font-bold text-mahreen-text">Pesanan terbaru</h2>
                        </div>
                        <a href="{{ route('account.orders.index') }}" class="mahreen-button-outline px-4 py-2">View All</a>
                    </div>

                    <div class="mt-5 grid gap-3">
                        @forelse ($latestOrders as $order)
                            <a href="{{ route('account.orders.show', $order->order_number) }}" class="flex flex-col gap-3 rounded-xl border border-mahreen-secondary p-4 transition duration-300 hover:-translate-y-0.5 hover:border-mahreen-primary hover:bg-mahreen-bg sm:flex-row sm:items-center sm:justify-between">
                                <div>
                                    <p class="font-bold text-mahreen-text">{{ $order->order_number }}</p>
                                    <p class="mt-1 text-sm text-mahreen-text/55">{{ $order->created_at->format('d M Y') }} · {{ ucfirst($order->order_status) }}</p>
                                </div>
                                <p class="font-extrabold text-mahreen-text">{{ $formatCurrency((float) $order->total_amount) }}</p>
                            </a>
                        @empty
                            <x-empty-state title="Belum ada pesanan" description="Pesanan kamu akan tampil di sini setelah checkout berhasil." action="Shop Now" :href="route('shop.index')" />
                        @endforelse
                    </div>
                </section>
            </div>
        </div>
    </div>
</x-app-layout>
