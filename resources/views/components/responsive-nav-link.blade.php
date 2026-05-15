@props(['active'])

@php
$classes = ($active ?? false)
            ? 'block w-full border-l-4 border-mahreen-primary bg-mahreen-bg py-2 pe-4 ps-3 text-start text-base font-semibold text-mahreen-text transition duration-150 ease-in-out focus:outline-none'
            : 'block w-full border-l-4 border-transparent py-2 pe-4 ps-3 text-start text-base font-medium text-mahreen-text/65 transition duration-150 ease-in-out hover:border-mahreen-secondary hover:bg-mahreen-bg hover:text-mahreen-text focus:outline-none';
@endphp

<a {{ $attributes->merge(['class' => $classes]) }}>
    {{ $slot }}
</a>
