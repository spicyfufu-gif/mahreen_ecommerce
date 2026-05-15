@props([
    'product',
    'wishlistId' => null,
    'isWishlisted' => null,
])

@php
    $name = data_get($product, 'name');
    $slug = data_get($product, 'slug', '#');
    $price = data_get($product, 'price');
    $discountPrice = data_get($product, 'discount_price');
    $images = data_get($product, 'images', []);
    $image = is_array($images) ? ($images[0] ?? null) : null;
    $imageExists = $image && file_exists(public_path('storage/'.$image));
    $url = $slug === '#' ? '#' : url('/products/'.$slug);
    $activeWishlist = $isWishlisted ?? (bool) data_get($product, 'is_wishlisted', false);
@endphp

<article {{ $attributes->merge(['class' => 'group overflow-hidden rounded-[1.35rem] border border-mahreen-secondary/80 bg-white shadow-[0_16px_42px_rgba(43,38,35,0.06)] transition duration-300 hover:-translate-y-1 hover:border-mahreen-primary/55 hover:shadow-[0_24px_70px_rgba(43,38,35,0.11)]']) }}>
    <div class="relative">
        <a href="{{ $url }}" class="block">
            <div class="relative aspect-[4/5] overflow-hidden bg-mahreen-secondary/70">
                @if ($imageExists)
                    <img src="{{ asset('storage/'.$image) }}" alt="{{ $name }}" loading="lazy" decoding="async" sizes="(min-width: 1280px) 33vw, (min-width: 640px) 50vw, 100vw" class="h-full w-full object-cover transition duration-500 group-hover:scale-105">
                @else
                    <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-mahreen-secondary via-mahreen-bg to-white">
                        <div class="h-20 w-36 rounded-t-full border-b-[10px] border-mahreen-primary/70"></div>
                    </div>
                @endif

                <div class="pointer-events-none absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-mahreen-text/24 to-transparent opacity-0 transition duration-300 group-hover:opacity-100"></div>

                <div class="absolute left-3 top-3 flex flex-wrap gap-2 pr-14">
                    @if (data_get($product, 'is_new_arrival'))
                        <x-badge>New Arrival</x-badge>
                    @endif
                    @if (data_get($product, 'is_best_seller'))
                        <x-badge variant="dark">Best Seller</x-badge>
                    @endif
                    @if ($discountPrice)
                        <x-badge variant="sale">Sale</x-badge>
                    @endif
                </div>
            </div>
        </a>

        @auth
            @if ($wishlistId)
                <form method="POST" action="{{ route('wishlist.destroy', $wishlistId) }}" class="absolute right-3 top-3 z-10" data-confirm="true" data-confirm-title="Remove from wishlist?" data-confirm-message="{{ $name }} akan dihapus dari wishlist kamu.">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="flex h-11 w-11 items-center justify-center rounded-full bg-mahreen-primary text-white shadow-sm ring-1 ring-white/70 transition hover:bg-mahreen-text" aria-label="Hapus {{ $name }} dari wishlist">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="currentColor" aria-hidden="true">
                            <path d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54z" />
                        </svg>
                    </button>
                </form>
            @else
                <form method="POST" action="{{ route('wishlist.toggle') }}" class="absolute right-3 top-3 z-10">
                    @csrf
                    <input type="hidden" name="product_id" value="{{ data_get($product, 'id') }}">
                    <button type="submit" class="flex h-11 w-11 items-center justify-center rounded-full shadow-sm ring-1 ring-white/70 transition {{ $activeWishlist ? 'bg-mahreen-primary text-white hover:bg-mahreen-text' : 'bg-white/95 text-mahreen-text/65 hover:bg-mahreen-primary hover:text-white' }}" aria-label="{{ $activeWishlist ? 'Hapus' : 'Tambah' }} {{ $name }} {{ $activeWishlist ? 'dari' : 'ke' }} wishlist">
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="{{ $activeWishlist ? 'currentColor' : 'none' }}" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54z" />
                        </svg>
                    </button>
                </form>
            @endif
        @else
            <a href="{{ route('login') }}" class="absolute right-3 top-3 z-10 flex h-11 w-11 items-center justify-center rounded-full bg-white/95 text-mahreen-text/65 shadow-sm ring-1 ring-white/70 transition hover:bg-mahreen-primary hover:text-white" aria-label="Login untuk tambah {{ $name }} ke wishlist">
                <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.9" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" d="M12 21.35l-1.45-1.32C5.4 15.36 2 12.28 2 8.5 2 5.42 4.42 3 7.5 3c1.74 0 3.41.81 4.5 2.08C13.09 3.81 14.76 3 16.5 3 19.58 3 22 5.42 22 8.5c0 3.78-3.4 6.86-8.55 11.54z" />
                </svg>
            </a>
        @endauth
    </div>

    <a href="{{ $url }}" class="block">
        <div class="p-4 sm:p-5">
            <p class="text-[11px] font-extrabold uppercase tracking-[0.18em] text-mahreen-primary">{{ data_get($product, 'category.name', 'Mahreen') }}</p>
            <h3 class="mt-2 line-clamp-2 text-base font-extrabold leading-6 text-mahreen-text transition group-hover:text-mahreen-primary">{{ $name }}</h3>
            <p class="mt-2 line-clamp-2 text-sm leading-6 text-mahreen-text/62">{{ data_get($product, 'short_description') }}</p>

            <div class="mt-5 flex items-end justify-between gap-3">
                <div class="min-w-0">
                @if ($discountPrice)
                    <p class="text-base font-bold text-mahreen-primary">Rp {{ number_format((float) $discountPrice, 0, ',', '.') }}</p>
                    <p class="text-sm text-mahreen-text/40 line-through">Rp {{ number_format((float) $price, 0, ',', '.') }}</p>
                @else
                    <p class="text-base font-bold text-mahreen-text">Rp {{ number_format((float) $price, 0, ',', '.') }}</p>
                @endif
                </div>
                <span class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-mahreen-bg text-mahreen-primary transition duration-300 group-hover:bg-mahreen-primary group-hover:text-white">
                    <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M7 17 17 7M9 7h8v8" />
                    </svg>
                </span>
            </div>
        </div>
    </a>
</article>
