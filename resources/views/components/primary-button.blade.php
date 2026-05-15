<button {{ $attributes->merge(['type' => 'submit', 'class' => 'inline-flex items-center justify-center rounded-full border border-transparent bg-mahreen-primary px-5 py-2.5 text-sm font-bold text-white shadow-[0_14px_32px_rgba(201,143,143,0.24)] transition duration-300 hover:-translate-y-0.5 hover:bg-mahreen-text focus:outline-none focus:ring-2 focus:ring-mahreen-primary focus:ring-offset-2']) }}>
    {{ $slot }}
</button>
