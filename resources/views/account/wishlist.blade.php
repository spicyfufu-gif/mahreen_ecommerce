<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Wishlist</p>
            <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Produk Favorit</h1>
            <p class="mt-1 text-sm text-mahreen-text/60">Koleksi produk yang kamu simpan untuk dilihat lagi nanti.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mahreen-container grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
            @include('account.partials.nav')

            <section class="mahreen-card p-4 sm:p-6">
                @if (session('status'))
                    <div class="mahreen-alert mahreen-alert-success mb-5">
                        {{ session('status') }}
                    </div>
                @endif

                @if ($wishlists->isNotEmpty())
                    <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                        @foreach ($wishlists as $wishlist)
                            @if ($wishlist->product)
                                <x-product-card :product="$wishlist->product" :wishlist-id="$wishlist->id" :is-wishlisted="true" />
                            @endif
                        @endforeach
                    </div>

                    <div class="mt-6">
                        {{ $wishlists->links() }}
                    </div>
                @else
                    <x-empty-state title="Wishlist masih kosong" description="Simpan produk favorit dari halaman produk untuk membangun wishlist kamu." action="Cari Produk" :href="route('shop.index')" />
                @endif
            </section>
        </div>
    </div>
</x-app-layout>
