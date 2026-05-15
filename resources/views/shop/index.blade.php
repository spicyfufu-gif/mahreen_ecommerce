@extends('layouts.app')

@section('title', 'Shop - Mahreen')
@section('meta_description', 'Jelajahi koleksi footwear wanita Mahreen, lengkap dengan filter kategori, size, warna, harga, best seller, sale, dan new arrival.')

@section('content')
    @php
        $activeFilters = collect([
            $filters['search'] ?? null,
            $filters['category'] ?? null,
            $filters['collection'] ?? null,
            $filters['min_price'] ?? null,
            $filters['max_price'] ?? null,
        ])->filter()->count() + count($filters['size'] ?? []) + count($filters['color'] ?? []);

        $sortLabels = [
            'newest' => 'Newest',
            'price_low' => 'Price: Low to High',
            'price_high' => 'Price: High to Low',
            'best_seller' => 'Best Seller',
        ];

        $collectionQuery = collect(request()->except(['page', 'collection']))
            ->reject(fn ($value) => $value === null || $value === '' || $value === [])
            ->all();
    @endphp

    <section x-data="{ filtersOpen: false }" class="bg-mahreen-bg">
        <div class="border-b border-mahreen-secondary bg-white/70">
            <div class="mahreen-container py-10 sm:py-14">
                <div class="grid gap-8 lg:grid-cols-[1.1fr_0.9fr] lg:items-end">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.24em] text-mahreen-primary">Mahreen Shop</p>
                        <h1 class="mt-3 text-4xl font-extrabold leading-tight text-mahreen-text sm:text-5xl">Semua koleksi footwear.</h1>
                        <p class="mt-4 max-w-2xl text-sm leading-7 text-mahreen-text/62 sm:text-base">
                            Pilih heels, flats, sandals, dan sneakers Mahreen dengan filter yang tetap tersimpan saat kamu menjelajah halaman.
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-2 lg:justify-end">
                        <a href="{{ route('shop.index', [...$collectionQuery, 'collection' => 'new-arrival']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ ($filters['collection'] ?? '') === 'new-arrival' ? 'border-mahreen-primary bg-mahreen-primary text-white' : 'border-mahreen-secondary bg-white text-mahreen-text/70 hover:border-mahreen-primary hover:text-mahreen-primary' }}">New Arrival</a>
                        <a href="{{ route('shop.index', [...$collectionQuery, 'collection' => 'best-seller']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ ($filters['collection'] ?? '') === 'best-seller' ? 'border-mahreen-primary bg-mahreen-primary text-white' : 'border-mahreen-secondary bg-white text-mahreen-text/70 hover:border-mahreen-primary hover:text-mahreen-primary' }}">Best Seller</a>
                        <a href="{{ route('shop.index', [...$collectionQuery, 'collection' => 'sale']) }}" class="rounded-full border px-4 py-2 text-sm font-semibold transition {{ ($filters['collection'] ?? '') === 'sale' ? 'border-mahreen-primary bg-mahreen-primary text-white' : 'border-mahreen-secondary bg-white text-mahreen-text/70 hover:border-mahreen-primary hover:text-mahreen-primary' }}">Sale</a>
                    </div>
                </div>
            </div>
        </div>

        <div class="mahreen-container py-8 sm:py-10">
            <div class="grid gap-8 lg:grid-cols-[18rem_1fr]">
                <aside class="hidden lg:block">
                    <div class="sticky top-24 rounded-2xl border border-mahreen-secondary bg-white p-5 shadow-sm">
                        <div class="mb-6 flex items-center justify-between">
                            <h2 class="text-lg font-bold text-mahreen-text">Filter</h2>
                            @if ($activeFilters > 0)
                                <span class="rounded-full bg-mahreen-secondary px-3 py-1 text-xs font-bold text-mahreen-text/65">{{ $activeFilters }} aktif</span>
                            @endif
                        </div>
                        @include('shop._filters', ['categories' => $categories, 'sizes' => $sizes, 'colors' => $colors, 'filters' => $filters, 'idPrefix' => 'desktop'])
                    </div>
                </aside>

                <div>
                    <div class="mb-5 flex flex-col gap-4 rounded-2xl border border-mahreen-secondary bg-white p-4 shadow-sm sm:flex-row sm:items-center sm:justify-between">
                        <div>
                            <p class="text-sm font-semibold text-mahreen-text">{{ $products->total() }} produk ditemukan</p>
                            <p class="mt-1 text-xs text-mahreen-text/52">Sort: {{ $sortLabels[$filters['sort'] ?? 'newest'] ?? 'Newest' }}</p>
                        </div>

                        <div class="flex gap-3">
                            <button type="button" @click="filtersOpen = true" class="mahreen-button-outline px-4 py-3 lg:hidden">
                                Filter
                                @if ($activeFilters > 0)
                                    <span class="ml-2 rounded-full bg-mahreen-primary px-2 py-0.5 text-xs text-white">{{ $activeFilters }}</span>
                                @endif
                            </button>

                            <form method="GET" action="{{ route('shop.index') }}" class="min-w-44">
                                @foreach (request()->except(['sort', 'page']) as $key => $value)
                                    @if (is_array($value))
                                        @foreach ($value as $item)
                                            <input type="hidden" name="{{ $key }}[]" value="{{ $item }}">
                                        @endforeach
                                    @else
                                        <input type="hidden" name="{{ $key }}" value="{{ $value }}">
                                    @endif
                                @endforeach
                                <label for="shop-sort" class="sr-only">Sorting produk</label>
                                <select id="shop-sort" name="sort" onchange="this.form.submit()" class="w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm font-semibold text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
                                    @foreach ($sortLabels as $value => $label)
                                        <option value="{{ $value }}" @selected(($filters['sort'] ?? 'newest') === $value)>{{ $label }}</option>
                                    @endforeach
                                </select>
                            </form>
                        </div>
                    </div>

                    @if ($products->isNotEmpty())
                        <div class="grid gap-5 sm:grid-cols-2 xl:grid-cols-3">
                            @foreach ($products as $product)
                                <x-product-card :product="$product" />
                            @endforeach
                        </div>

                        <div class="mt-8">
                            {{ $products->links() }}
                        </div>
                    @else
                        <x-empty-state
                            title="Produk tidak ditemukan"
                            description="Coba ubah kata pencarian, kategori, size, warna, atau rentang harga untuk menemukan koleksi Mahreen yang cocok."
                            action="Reset Filter"
                            :href="route('shop.index')"
                        />
                    @endif
                </div>
            </div>
        </div>

        <div x-show="filtersOpen" x-cloak class="fixed inset-0 z-[70] lg:hidden" aria-modal="true" role="dialog">
            <div x-show="filtersOpen" x-transition.opacity @click="filtersOpen = false" class="absolute inset-0 bg-mahreen-text/45"></div>
            <div x-show="filtersOpen" x-transition:enter="transition ease-out duration-200" x-transition:enter-start="translate-y-full" x-transition:enter-end="translate-y-0" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0" x-transition:leave-end="translate-y-full" class="absolute inset-x-0 bottom-0 max-h-[86vh] overflow-y-auto rounded-t-[1.5rem] bg-mahreen-bg p-5 shadow-2xl">
                <div class="mb-5 flex items-center justify-between">
                    <div>
                        <h2 class="text-lg font-bold text-mahreen-text">Filter Produk</h2>
                        <p class="mt-1 text-xs text-mahreen-text/52">{{ $activeFilters }} filter aktif</p>
                    </div>
                    <button type="button" @click="filtersOpen = false" class="flex h-10 w-10 items-center justify-center rounded-full border border-mahreen-secondary bg-white text-mahreen-text transition hover:border-mahreen-primary hover:text-mahreen-primary">
                        <span class="sr-only">Tutup filter</span>
                        <svg class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                        </svg>
                    </button>
                </div>

                <div class="rounded-2xl border border-mahreen-secondary bg-white p-5">
                    @include('shop._filters', ['categories' => $categories, 'sizes' => $sizes, 'colors' => $colors, 'filters' => $filters, 'idPrefix' => 'mobile'])
                </div>
            </div>
        </div>
    </section>
@endsection
