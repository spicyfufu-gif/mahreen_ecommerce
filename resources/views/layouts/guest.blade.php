<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ config('app.name', 'Mahreen') }}</title>

        <!-- Fonts -->
        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600&display=swap" rel="stylesheet" />

        <!-- Scripts -->
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="font-sans text-mahreen-text antialiased">
        <div class="flex min-h-screen flex-col items-center justify-center bg-mahreen-bg px-4 py-10">
            <div class="mb-8 text-center">
                <a href="/" class="text-3xl font-semibold tracking-wide text-mahreen-text">
                    Mahreen
                </a>
                <p class="mt-2 text-sm text-mahreen-text/60">Premium footwear for everyday poise.</p>
            </div>

            <div class="w-full max-w-md overflow-hidden rounded-2xl border border-mahreen-secondary bg-white px-6 py-6 shadow-sm">
                {{ $slot }}
            </div>
        </div>
    </body>
</html>
