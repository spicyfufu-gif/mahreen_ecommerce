@props(['value'])

<label {{ $attributes->merge(['class' => 'block text-sm font-semibold text-mahreen-text']) }}>
    {{ $value ?? $slot }}
</label>
