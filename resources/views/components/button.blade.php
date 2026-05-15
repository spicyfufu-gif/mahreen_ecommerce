@props([
    'href' => null,
    'variant' => 'primary',
    'size' => 'md',
    'type' => 'button',
])

@php
    $base = 'inline-flex items-center justify-center gap-2 rounded-full font-bold transition duration-300 focus:outline-none focus:ring-2 focus:ring-mahreen-primary focus:ring-offset-2 disabled:pointer-events-none disabled:opacity-60';

    $variants = [
        'primary' => 'bg-mahreen-primary text-white shadow-[0_14px_32px_rgba(201,143,143,0.24)] hover:-translate-y-0.5 hover:bg-mahreen-text hover:shadow-[0_18px_42px_rgba(43,38,35,0.18)]',
        'secondary' => 'bg-mahreen-text text-white shadow-[0_14px_32px_rgba(43,38,35,0.16)] hover:-translate-y-0.5 hover:bg-mahreen-primary',
        'outline' => 'border border-mahreen-primary/45 bg-white/75 text-mahreen-text shadow-sm hover:-translate-y-0.5 hover:border-mahreen-primary hover:bg-white hover:text-mahreen-primary hover:shadow-[0_14px_34px_rgba(43,38,35,0.08)]',
        'ghost' => 'bg-transparent text-mahreen-text hover:-translate-y-0.5 hover:bg-white hover:text-mahreen-primary',
        'danger' => 'bg-red-600 text-white shadow-[0_14px_32px_rgba(220,38,38,0.18)] hover:-translate-y-0.5 hover:bg-red-700',
    ];

    $sizes = [
        'sm' => 'px-4 py-2 text-xs',
        'md' => 'px-5 py-2.5 text-sm',
        'lg' => 'px-6 py-3 text-sm',
    ];

    $classes = $base.' '.($variants[$variant] ?? $variants['primary']).' '.($sizes[$size] ?? $sizes['md']);
@endphp

@if ($href)
    <a href="{{ $href }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </a>
@else
    <button type="{{ $type }}" {{ $attributes->merge(['class' => $classes]) }}>
        {{ $slot }}
    </button>
@endif
