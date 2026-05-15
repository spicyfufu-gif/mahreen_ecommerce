@php
    $links = [
        ['label' => 'Overview', 'route' => 'account.index', 'active' => 'account.index'],
        ['label' => 'Orders', 'route' => 'account.orders.index', 'active' => 'account.orders.*'],
        ['label' => 'Wishlist', 'route' => 'account.wishlist', 'active' => 'account.wishlist'],
        ['label' => 'Addresses', 'route' => 'account.addresses', 'active' => 'account.addresses'],
    ];
@endphp

<aside class="mahreen-card p-3 lg:self-start">
    <nav class="grid gap-1 text-sm font-semibold text-mahreen-text/70" aria-label="Account navigation">
        @foreach ($links as $link)
            <a
                href="{{ route($link['route']) }}"
                class="rounded-xl px-4 py-3 transition duration-300 {{ request()->routeIs($link['active']) ? 'bg-mahreen-text text-white shadow-sm' : 'hover:bg-mahreen-bg hover:text-mahreen-primary' }}"
            >
                {{ $link['label'] }}
            </a>
        @endforeach
    </nav>
</aside>
