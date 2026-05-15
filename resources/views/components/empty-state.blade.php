@props([
    'title' => 'Belum ada data',
    'description' => 'Item yang kamu cari belum tersedia.',
    'action' => null,
    'href' => null,
])

<div {{ $attributes->merge(['class' => 'relative overflow-hidden rounded-[1.5rem] border border-dashed border-mahreen-primary/35 bg-white px-6 py-12 text-center shadow-[0_18px_45px_rgba(43,38,35,0.06)]']) }}>
    <div class="absolute inset-x-8 top-0 h-px bg-gradient-to-r from-transparent via-mahreen-primary/40 to-transparent"></div>
    <div class="mx-auto flex h-16 w-16 items-center justify-center rounded-full bg-mahreen-bg text-mahreen-primary ring-8 ring-mahreen-secondary/35">
        <svg class="h-8 w-8" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M6 8h12l-1.1 11.2A2 2 0 0 1 14.9 21H9.1a2 2 0 0 1-2-1.8L6 8Z" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M9 8a3 3 0 0 1 6 0" />
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7" d="M10 13h4" />
        </svg>
    </div>
    <h3 class="mt-6 text-xl font-extrabold text-mahreen-text">{{ $title }}</h3>
    <p class="mx-auto mt-2 max-w-md text-sm leading-7 text-mahreen-text/60">{{ $description }}</p>

    @if ($action && $href)
        <x-button href="{{ $href }}" class="mt-6">{{ $action }}</x-button>
    @endif
</div>
