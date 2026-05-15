@props(['disabled' => false])

<input @disabled($disabled) {{ $attributes->merge(['class' => 'rounded-xl border-mahreen-secondary bg-white text-mahreen-text shadow-sm transition duration-200 placeholder:text-mahreen-text/35 focus:border-mahreen-primary focus:ring-mahreen-primary']) }}>
