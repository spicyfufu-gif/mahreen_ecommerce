@props([
    'variant' => 'rose',
])

@php
    $variants = [
        'rose' => 'bg-white/95 text-mahreen-primary ring-mahreen-primary/15 shadow-sm',
        'gold' => 'bg-mahreen-gold text-white ring-mahreen-gold/20 shadow-sm',
        'dark' => 'bg-mahreen-text text-white ring-mahreen-text/15 shadow-sm',
        'soft' => 'bg-mahreen-secondary/80 text-mahreen-text ring-mahreen-primary/10',
        'sale' => 'bg-red-600 text-white ring-red-500/20 shadow-sm',
        'success' => 'bg-emerald-50 text-emerald-700 ring-emerald-200',
    ];
@endphp

<span {{ $attributes->merge(['class' => 'inline-flex items-center rounded-full px-3 py-1 text-[10px] font-extrabold uppercase tracking-[0.16em] ring-1 '.($variants[$variant] ?? $variants['rose'])]) }}>
    {{ $slot }}
</span>
