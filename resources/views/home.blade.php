@extends('layouts.app')

@section('title', 'Mahreen - Footwear Wanita Premium')
@section('meta_description', 'Belanja footwear wanita Mahreen: heels, flats, sandals, wedges, dan sneakers dengan desain elegan, nyaman, dan premium untuk gaya harian.')

@section('content')
    <section class="overflow-hidden bg-white">
        <div class="grid min-h-[34rem] lg:grid-cols-[minmax(0,0.95fr)_minmax(0,1.05fr)]">
            <div class="mahreen-container flex items-center py-12 lg:py-16">
                <div class="max-w-2xl">
                <h1 class="text-4xl font-extrabold leading-[1.05] text-mahreen-text sm:text-5xl lg:text-6xl">
                    Langkah Cantik untuk Setiap Hari
                </h1>
                <p class="mt-6 max-w-xl text-base leading-8 text-mahreen-text/68 sm:text-lg">
                    Temukan koleksi footwear wanita yang nyaman, elegan, dan mudah dipadukan untuk berbagai momen.
                </p>
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button href="{{ url('/shop') }}" size="lg">Lihat Koleksi</x-button>
                    <x-button href="{{ url('/shop?collection=new-arrival') }}" variant="outline" size="lg">New Arrival</x-button>
                </div>
                <div class="mt-10 grid max-w-lg grid-cols-3 gap-3 text-xs font-bold text-mahreen-text/62">
                    <div class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg px-4 py-3">
                        <span class="block text-mahreen-primary">Premium</span>
                        <span class="mt-1 block">feel</span>
                    </div>
                    <div class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg px-4 py-3">
                        <span class="block text-mahreen-primary">Daily</span>
                        <span class="mt-1 block">comfort</span>
                    </div>
                    <div class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg px-4 py-3">
                        <span class="block text-mahreen-primary">Elegant</span>
                        <span class="mt-1 block">finish</span>
                    </div>
                </div>
                        </div>
            </div>

            <div class="relative min-h-[24rem] lg:min-h-0">
                <img src="{{ asset('images/mahreen-hero-footwear.png') }}" alt="Mahreen embellished heels on an ivory studio backdrop" class="h-full min-h-[24rem] w-full bg-white object-contain object-center lg:min-h-[34rem]">
                <div class="absolute inset-y-0 left-0 hidden w-32 bg-gradient-to-r from-white to-transparent lg:block"></div>
                <div class="absolute inset-x-0 bottom-0 h-24 bg-gradient-to-t from-white to-transparent"></div>
                </div>
        </div>
    </section>

    <section id="collections" class="bg-white py-16 sm:py-20">
        <div class="mahreen-container">
            <x-section-heading
                eyebrow="Shop by Category"
                title="Pilihan footwear untuk setiap ritme hari."
                description="Temukan kategori favorit Mahreen, dari heels elegan sampai slip on praktis untuk rutinitas harian."
            />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                @foreach ($categories as $category)
                    <a href="{{ url('/shop?category='.$category['slug']) }}" class="group rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-6 transition duration-300 hover:-translate-y-1 hover:border-mahreen-primary hover:bg-white hover:shadow-xl hover:shadow-mahreen-primary/10">
                        <div class="mb-8 flex h-12 w-12 items-center justify-center rounded-full bg-white text-mahreen-primary shadow-sm transition group-hover:bg-mahreen-primary group-hover:text-white">
                            <span class="text-lg font-bold">{{ substr($category['name'], 0, 1) }}</span>
                        </div>
                        <h3 class="text-xl font-bold text-mahreen-text">{{ $category['name'] }}</h3>
                        <p class="mt-3 text-sm leading-6 text-mahreen-text/62">{{ $category['description'] }}</p>
                    </a>
                @endforeach
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="mahreen-container">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading
                    eyebrow="Featured"
                    title="Featured products"
                    description="Kurasi pilihan Mahreen untuk tampilan feminin yang mudah dipakai dari pagi sampai malam."
                />
                <x-button href="{{ url('/shop') }}" variant="ghost">View All</x-button>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($featuredProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <x-empty-state class="sm:col-span-2 lg:col-span-4" title="Featured products belum tersedia" description="Jalankan seeder atau tambahkan produk dengan flag featured untuk menampilkan koleksi di bagian ini." />
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mahreen-container">
            <x-section-heading
                eyebrow="Loved Pieces"
                title="Best seller"
                description="Pasangan favorit customer Mahreen dengan desain elegan dan rasa pakai yang nyaman."
                align="center"
            />

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($bestSellerProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <x-empty-state class="sm:col-span-2 lg:col-span-4" title="Best seller belum tersedia" description="Produk dengan flag best seller akan tampil otomatis dari database." />
                @endforelse
            </div>
        </div>
    </section>

    <section id="new-arrivals" class="py-16 sm:py-20">
        <div class="mahreen-container">
            <div class="flex flex-col gap-5 sm:flex-row sm:items-end sm:justify-between">
                <x-section-heading
                    eyebrow="Fresh Drop"
                    title="New arrival"
                    description="Model terbaru untuk melengkapi wardrobe dengan nuansa modern, lembut, dan premium."
                />
                <x-button href="{{ url('/shop?collection=new-arrival') }}" variant="outline">Explore New Arrival</x-button>
            </div>

            <div class="mt-10 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                @forelse ($newArrivalProducts as $product)
                    <x-product-card :product="$product" />
                @empty
                    <x-empty-state class="sm:col-span-2 lg:col-span-4" title="New arrival belum tersedia" description="Produk terbaru dengan flag new arrival akan muncul di sini." />
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-mahreen-text py-16 text-white sm:py-20">
        <div class="mahreen-container">
            <div class="grid gap-5 lg:grid-cols-2">
                @forelse ($banners as $banner)
                    <article class="relative overflow-hidden rounded-[1.75rem] border border-white/10 bg-white/8 p-7 shadow-xl shadow-black/10 sm:p-8">
                        <div class="absolute -right-10 -top-10 h-40 w-40 rounded-full bg-mahreen-primary/25 blur-2xl"></div>
                        <div class="relative max-w-xl">
                            <x-badge variant="gold">Promo</x-badge>
                            <h2 class="mt-5 text-2xl font-bold leading-tight sm:text-3xl">{{ $banner->title }}</h2>
                            @if ($banner->subtitle)
                                <p class="mt-4 text-sm leading-7 text-white/68">{{ $banner->subtitle }}</p>
                            @endif
                            @if ($banner->cta_text && $banner->cta_link)
                                <x-button href="{{ $banner->cta_link }}" variant="primary" class="mt-7">{{ $banner->cta_text }}</x-button>
                            @endif
                        </div>
                    </article>
                @empty
                    <x-empty-state class="bg-white text-mahreen-text lg:col-span-2" title="Promo banner belum tersedia" description="Banner aktif dari tabel banners akan ditampilkan otomatis pada area promo homepage." />
                @endforelse
            </div>
        </div>
    </section>

    <section class="bg-white py-16 sm:py-20">
        <div class="mahreen-container grid gap-10 lg:grid-cols-[0.9fr_1.1fr] lg:items-center">
            <div class="rounded-[1.75rem] bg-mahreen-secondary p-6">
                <div class="aspect-[4/5] rounded-[1.25rem] border border-white/70 bg-white/55 p-6 shadow-inner">
                    <div class="flex h-full flex-col justify-between">
                        <div class="h-20 w-20 rounded-full bg-mahreen-primary/30"></div>
                        <div>
                            <div class="mb-8 h-24 w-44 rounded-t-full border-b-[12px] border-mahreen-primary"></div>
                            <p class="text-sm font-bold uppercase tracking-[0.22em] text-mahreen-text/45">Mahreen Story</p>
                        </div>
                    </div>
                </div>
            </div>
            <div>
                <x-section-heading
                    eyebrow="Brand Story"
                    title="Footwear wanita yang terasa cantik sejak langkah pertama."
                    description="Mahreen menghadirkan footwear wanita yang menggabungkan kenyamanan, desain elegan, dan gaya modern. Setiap koleksi dirancang agar mudah dipadukan, terasa ringan dipakai, dan tetap memberi sentuhan premium untuk berbagai momen."
                />
                <div class="mt-8 flex flex-col gap-3 sm:flex-row">
                    <x-button href="{{ url('/about') }}">Tentang Mahreen</x-button>
                    <x-button href="{{ url('/shop') }}" variant="outline">Mulai Belanja</x-button>
                </div>
            </div>
        </div>
    </section>

    <section class="py-16 sm:py-20">
        <div class="mahreen-container">
            <x-section-heading
                eyebrow="Why Mahreen"
                title="Premium feel, ready for everyday movement."
                align="center"
            />

            <div class="mt-10 grid gap-4 sm:grid-cols-2 lg:grid-cols-4">
                @foreach ([
                    ['Comfortable Fit', 'Bantalan lembut dan bentuk yang nyaman untuk dipakai lebih lama.'],
                    ['Elegant Design', 'Siluet feminin yang rapi untuk kerja, acara, dan daily styling.'],
                    ['Daily Wear Ready', 'Mudah dipadukan dengan outfit santai maupun semi formal.'],
                    ['Affordable Premium', 'Tampilan premium dengan harga yang tetap bersahabat.'],
                ] as [$title, $description])
                    <article class="rounded-2xl border border-mahreen-secondary bg-white p-6 shadow-sm transition hover:-translate-y-1 hover:border-mahreen-primary hover:shadow-xl hover:shadow-mahreen-primary/10">
                        <div class="mb-6 h-1.5 w-12 rounded-full bg-mahreen-primary"></div>
                        <h3 class="text-lg font-bold text-mahreen-text">{{ $title }}</h3>
                        <p class="mt-3 text-sm leading-6 text-mahreen-text/62">{{ $description }}</p>
                    </article>
                @endforeach
            </div>
        </div>
    </section>

    <section class="pb-16 sm:pb-20">
        <div class="mahreen-container">
            <div class="grid overflow-hidden rounded-[2rem] bg-mahreen-secondary lg:grid-cols-[1.05fr_0.95fr]">
                <div class="p-7 sm:p-10 lg:p-12">
                    <x-section-heading
                        eyebrow="Newsletter"
                        title="Dapatkan kabar koleksi terbaru Mahreen."
                        description="Masuk ke daftar newsletter untuk menerima update new arrival, promo musiman, dan inspirasi styling footwear wanita."
                    />
                    <form class="mt-8 flex flex-col gap-3 sm:flex-row">
                        <label class="sr-only" for="newsletter-email">Email address</label>
                        <input id="newsletter-email" type="email" placeholder="Email kamu" class="min-h-12 flex-1 rounded-full border-white bg-white px-5 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
                        <x-button type="submit" class="min-h-12">Subscribe</x-button>
                    </form>
                </div>
                <div class="min-h-72 bg-gradient-to-br from-white/75 via-mahreen-bg to-mahreen-primary/25 p-8">
                    <div class="flex h-full items-center justify-center rounded-[1.5rem] border border-white/80 bg-white/45">
                        <div class="h-28 w-48 rounded-t-full border-b-[14px] border-mahreen-text/80"></div>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
