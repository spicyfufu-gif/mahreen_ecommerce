@props([
    'eyebrow' => null,
    'title',
    'description' => null,
    'align' => 'left',
])

@php
    $alignment = $align === 'center' ? 'mx-auto text-center' : '';
@endphp

<div {{ $attributes->merge(['class' => 'max-w-2xl '.$alignment]) }}>
    @if ($eyebrow)
        <p class="text-xs font-bold uppercase tracking-[0.24em] text-mahreen-gold">{{ $eyebrow }}</p>
    @endif
    <h2 class="mt-3 text-2xl font-bold leading-tight text-mahreen-text sm:text-3xl lg:text-4xl">{{ $title }}</h2>
    @if ($description)
        <p class="mt-4 text-sm leading-7 text-mahreen-text/65 sm:text-base">{{ $description }}</p>
    @endif
</div>
