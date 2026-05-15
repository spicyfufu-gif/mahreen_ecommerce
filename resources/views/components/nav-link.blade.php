@props(['active'])

@php
$classes = ($active ?? false)
            ? 'inline-flex items-center border-b-2 border-mahreen-primary px-1 pt-1 text-sm font-semibold leading-5 text-mahreen-text transition duration-150 ease-in-out focus:outline-none'
            : 'inline-flex items-center border-b-2 border-transparent px-1 pt-1 text-sm font-medium leading-5 text-mahreen-text/60 transition duration-150 ease-in-out hover:border-mahreen-secondary hover:text-mahreen-text focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
