@extends('layouts.app')

@section('title', 'Mahreen - Elegant Footwear for Women')

@section('content')
    <section class="overflow-hidden">
        <div class="mahreen-container grid min-h-[calc(100vh-4rem)] items-center gap-10 py-12 lg:grid-cols-[1.05fr_0.95fr] lg:py-16">
            <div class="max-w-2xl">
                <h1 class="text-4xl font-semibold leading-tight text-mahreen-text sm:text-5xl lg:text-6xl">
                    Every step, styled with quiet confidence.
                </h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-mahreen-text/70">
                    Mahreen curates heels, sandals, flats, wedges, sneakers, slip-ons, and daily shoes with a feminine premium finish for workdays, celebrations, and effortless weekends.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <a href="#collections" class="mahreen-button">Explore Collection</a>
                    @guest
                        <a href="{{ route('register') }}" class="mahreen-button-outline">Create Account</a>
                    @else
                        <a href="{{ route('dashboard') }}" class="mahreen-button-outline">Go to Dashboard</a>
                    @endguest
                </div>
            </div>

            <div class="relative">
                <div class="relative overflow-hidden rounded-[2rem] border border-mahreen-secondary bg-white p-4 shadow-sm">
                    <div class="aspect-[4/5] rounded-[1.5rem] bg-mahreen-secondary p-6">
                        <div class="flex h-full flex-col justify-between rounded-[1.25rem] border border-white/70 bg-white/60 p-6">
                            <div>
                                <h2 class="mt-3 text-3xl font-semibold text-mahreen-text">Soft rose heels</h2>
                            </div>
                            <div class="mx-auto flex h-52 w-52 items-center justify-center rounded-full border border-mahreen-primary/30 bg-white/70">
                                <div class="h-24 w-36 rounded-t-full border-b-8 border-mahreen-primary"></div>
                            </div>
                            <div class="grid grid-cols-2 gap-4">
                                <div class="rounded-2xl bg-white/80 p-4">
                                    <p class="text-xs uppercase tracking-[0.2em] text-mahreen-text/50">Comfort</p>
                                    <p class="mt-2 text-2xl font-semibold">8h</p>
                                </div>
                                <div class="rounded-2xl bg-mahreen-text p-4 text-white">
                                    <p class="text-xs uppercase tracking-[0.2em] text-white/50">Finish</p>
                                    <p class="mt-2 text-2xl font-semibold">Satin</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section id="collections" class="bg-white py-16">
        <div class="mahreen-container">
            <div class="max-w-2xl">
                <p class="text-sm font-semibold uppercase tracking-[0.24em] text-mahreen-gold">Collections</p>
                <h2 class="mt-3 text-3xl font-semibold text-mahreen-text">Designed for every rhythm of her day.</h2>
            </div>

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach (['Heels', 'Sandals', 'Flats', 'Wedges', 'Sneakers', 'Slip-on', 'Daily Shoes', 'Workwear'] as $category)
                    <article class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5 transition hover:-translate-y-1 hover:border-mahreen-primary hover:bg-white">
                        <div class="mb-10 h-2 w-12 rounded-full bg-mahreen-primary"></div>
                        <h3 class="text-lg font-semibold">{{ $category }}</h3>
                        <p class="mt-3 text-sm leading-6 text-mahreen-text/65">Clean silhouettes, soft tones, and versatile comfort for polished daily styling.</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section id="new-arrivals" class="py-16">
        <div class="mahreen-container grid gap-8 lg:grid-cols-3">
            @foreach ([
                ['Rose Classic Heel', 'Elegant pointed heel for formal moments.', 'Rp 489.000'],
                ['Pearl Daily Flat', 'Lightweight flat with premium soft lining.', 'Rp 329.000'],
                ['Nude Weekend Sandal', 'Minimal sandal for refined casual looks.', 'Rp 379.000'],
            ] as [$name, $description, $price])
                <article class="rounded-2xl bg-white p-5 shadow-sm">
                    <div class="flex aspect-[4/3] items-center justify-center rounded-xl bg-mahreen-secondary">
                        <div class="h-16 w-28 rounded-t-full border-b-4 border-mahreen-primary"></div>
                    </div>
                    <h3 class="mt-5 text-xl font-semibold">{{ $name }}</h3>
                    <p class="mt-2 text-sm leading-6 text-mahreen-text/65">{{ $description }}</p>
                    <p class="mt-4 font-semibold text-mahreen-primary">{{ $price }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
