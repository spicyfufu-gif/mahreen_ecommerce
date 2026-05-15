@props([
    'categories',
    'sizes',
    'colors',
    'filters',
    'idPrefix' => 'filters',
])

@php
    $selectedSizes = $filters['size'] ?? [];
    $selectedColors = $filters['color'] ?? [];
    $colorMap = [
        'Black' => '#1f1a17',
        'Brown' => '#8a5a3c',
        'Champagne' => '#d9c08f',
        'Cream' => '#f1e4cf',
        'Grey' => '#9ca3af',
        'Ivory' => '#fff8e8',
        'Maroon' => '#7f1d1d',
        'Nude' => '#d9a98f',
        'Rose Gold' => '#b76e79',
        'Tan' => '#c79a63',
        'White' => '#ffffff',
    ];
@endphp

<form method="GET" action="{{ route('shop.index') }}" class="space-y-7">
    <div>
        <label for="{{ $idPrefix }}-search" class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Search</label>
        <input id="{{ $idPrefix }}-search" name="search" type="search" value="{{ $filters['search'] ?? '' }}" placeholder="Cari produk" class="mt-3 w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
    </div>

    <div>
        <label for="{{ $idPrefix }}-category" class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Kategori</label>
        <select id="{{ $idPrefix }}-category" name="category" class="mt-3 w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
            <option value="">Semua kategori</option>
            @foreach ($categories as $category)
                @php
                    $categorySlug = data_get($category, 'slug');
                    $categoryName = data_get($category, 'name');
                @endphp
                <option value="{{ $categorySlug }}" @selected(($filters['category'] ?? '') === $categorySlug)>{{ $categoryName }}</option>
            @endforeach
        </select>
    </div>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Size</p>
        <div class="mt-3 flex flex-wrap gap-2">
            @foreach ($sizes as $size)
                <label for="{{ $idPrefix }}-size-{{ $loop->index }}" class="cursor-pointer">
                    <input id="{{ $idPrefix }}-size-{{ $loop->index }}" type="checkbox" name="size[]" value="{{ $size }}" class="peer sr-only" @checked(in_array($size, $selectedSizes, true))>
                    <span class="inline-flex min-h-10 min-w-12 items-center justify-center rounded-full border border-mahreen-secondary bg-white px-4 text-sm font-semibold text-mahreen-text/70 transition peer-checked:border-mahreen-primary peer-checked:bg-mahreen-primary peer-checked:text-white">
                        {{ $size }}
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Warna</p>
        <div class="mt-3 grid gap-2">
            @foreach ($colors as $color)
                <label for="{{ $idPrefix }}-color-{{ $loop->index }}" class="cursor-pointer">
                    <input id="{{ $idPrefix }}-color-{{ $loop->index }}" type="checkbox" name="color[]" value="{{ $color }}" class="peer sr-only" @checked(in_array($color, $selectedColors, true))>
                    <span class="flex items-center justify-between gap-3 rounded-full border border-mahreen-secondary bg-white px-4 py-3 text-sm font-semibold text-mahreen-text/72 transition hover:border-mahreen-primary peer-checked:border-mahreen-primary peer-checked:bg-mahreen-secondary/55">
                        <span class="inline-flex items-center gap-3">
                            <span class="h-4 w-4 rounded-full border border-mahreen-text/10" style="background-color: {{ $colorMap[$color] ?? '#E8D8CC' }}"></span>
                            {{ $color }}
                        </span>
                        <span class="flex h-4 w-4 items-center justify-center rounded-full border border-mahreen-secondary bg-white text-white peer-checked:bg-mahreen-primary">
                            <span class="h-1.5 w-1.5 rounded-full bg-current"></span>
                        </span>
                    </span>
                </label>
            @endforeach
        </div>
    </div>

    <div>
        <p class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Harga</p>
        <div class="mt-3 grid grid-cols-2 gap-3">
            <div>
                <label for="{{ $idPrefix }}-min-price" class="sr-only">Harga minimum</label>
                <input id="{{ $idPrefix }}-min-price" name="min_price" type="number" min="0" inputmode="numeric" value="{{ $filters['min_price'] ?? '' }}" placeholder="Min" class="w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
            </div>
            <div>
                <label for="{{ $idPrefix }}-max-price" class="sr-only">Harga maksimum</label>
                <input id="{{ $idPrefix }}-max-price" name="max_price" type="number" min="0" inputmode="numeric" value="{{ $filters['max_price'] ?? '' }}" placeholder="Max" class="w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
            </div>
        </div>
    </div>

    <input type="hidden" name="sort" value="{{ $filters['sort'] ?? 'newest' }}">
    @if (! empty($filters['collection']))
        <input type="hidden" name="collection" value="{{ $filters['collection'] }}">
    @endif

    <div class="grid gap-3 pt-1">
        <button type="submit" class="mahreen-button w-full">Terapkan Filter</button>
        <a href="{{ route('shop.index') }}" class="mahreen-button-outline w-full">Reset</a>
    </div>
</form>
