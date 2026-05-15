<button {{ $attributes->merge(['type' => 'button', 'class' => 'inline-flex items-center justify-center rounded-full border border-mahreen-primary/45 bg-white px-5 py-2.5 text-sm font-bold text-mahreen-text shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-mahreen-primary hover:text-mahreen-primary focus:outline-none focus:ring-2 focus:ring-mahreen-primary focus:ring-offset-2 disabled:opacity-60']) }}>
    {{ $slot }}
</button>
