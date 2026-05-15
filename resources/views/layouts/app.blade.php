<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        @php
            $seoTitle = trim($__env->yieldContent('title', config('app.name', 'Mahreen')));
            $seoDescription = trim($__env->yieldContent('meta_description', 'Mahreen menghadirkan footwear wanita premium yang nyaman, elegan, dan mudah dipadukan untuk gaya harian modern.'));
            $seoImage = trim($__env->yieldContent('og_image', asset('images/mahreen-og.svg')));
            $seoUrl = trim($__env->yieldContent('canonical', url()->current()));
        @endphp

        <title>{{ $seoTitle }}</title>
        <meta name="description" content="{{ $seoDescription }}">
        <link rel="canonical" href="{{ $seoUrl }}">

        <meta property="og:type" content="@yield('og_type', 'website')">
        <meta property="og:site_name" content="{{ config('app.name', 'Mahreen') }}">
        <meta property="og:title" content="{{ $seoTitle }}">
        <meta property="og:description" content="{{ $seoDescription }}">
        <meta property="og:url" content="{{ $seoUrl }}">
        <meta property="og:image" content="{{ $seoImage }}">
        <meta name="twitter:card" content="summary_large_image">
        <meta name="twitter:title" content="{{ $seoTitle }}">
        <meta name="twitter:description" content="{{ $seoDescription }}">
        <meta name="twitter:image" content="{{ $seoImage }}">

        <link rel="preconnect" href="https://fonts.bunny.net">
        <link href="https://fonts.bunny.net/css?family=figtree:400,500,600,700,800&display=swap" rel="stylesheet">

        @vite(['resources/css/app.css', 'resources/js/app.js'])
    </head>
    <body class="min-h-screen bg-mahreen-bg font-sans text-mahreen-text antialiased">
        <div
            x-data="{
                toast: {
                    show: @js((bool) session('status') || $errors->any()),
                    type: @js($errors->any() ? 'error' : 'success'),
                    message: @js($errors->any() ? $errors->first() : session('status')),
                },
                confirm: { show: false, title: '', message: '', form: null },
                openConfirm(event) {
                    this.confirm = {
                        show: true,
                        title: event.detail.title || 'Konfirmasi tindakan',
                        message: event.detail.message || 'Lanjutkan tindakan ini?',
                        form: event.detail.form || null,
                    };
                },
                confirmAction() {
                    if (this.confirm.form) {
                        this.confirm.form.submit();
                    }
                    this.confirm.show = false;
                },
            }"
            x-init="
                if (toast.show) setTimeout(() => toast.show = false, 4200);
                document.addEventListener('mahreen:confirm', (event) => openConfirm(event));
                document.addEventListener('submit', (event) => {
                    const form = event.target;
                    if (! form.matches('form')) return;
                    if (form.dataset.confirm && ! form.dataset.confirmed) {
                        event.preventDefault();
                        openConfirm({
                            detail: {
                                form,
                                title: form.dataset.confirmTitle,
                                message: form.dataset.confirmMessage,
                            },
                        });
                        return;
                    }
                    form.classList.add('mahreen-loading');
                    form.querySelectorAll('[type=submit]').forEach((button) => button.disabled = true);
                }, true);
            "
            class="flex min-h-screen flex-col"
        >
            <header x-data="{ open: false }" class="sticky top-0 z-50 border-b border-mahreen-secondary/80 bg-mahreen-bg/95 shadow-[0_1px_20px_rgba(43,38,35,0.04)] backdrop-blur">
                <div class="mahreen-container">
                    <div class="flex h-16 items-center justify-between gap-4 lg:h-20">
                        <a href="{{ route('home') }}" class="group inline-flex items-center gap-3" aria-label="Mahreen Home">
                            <span class="flex h-10 w-10 items-center justify-center rounded-full bg-mahreen-text text-sm font-bold text-white shadow-sm transition group-hover:bg-mahreen-primary">M</span>
                            <span class="text-xl font-semibold tracking-[0.08em] text-mahreen-text">Mahreen</span>
                        </a>

                        <nav class="hidden items-center gap-7 text-sm font-semibold text-mahreen-text/70 lg:flex" aria-label="Primary navigation">
                            <a href="{{ route('home') }}" class="transition hover:text-mahreen-primary">Home</a>
                            <a href="{{ url('/shop') }}" class="transition hover:text-mahreen-primary">Shop</a>
                            <a href="{{ url('/shop?collection=new-arrival') }}" class="transition hover:text-mahreen-primary">New Arrival</a>
                            <a href="{{ url('/shop?collection=best-seller') }}" class="transition hover:text-mahreen-primary">Best Seller</a>
                            <a href="{{ url('/about') }}" class="transition hover:text-mahreen-primary">About</a>
                            <a href="{{ url('/contact') }}" class="transition hover:text-mahreen-primary">Contact</a>
                        </nav>

                        <div class="hidden items-center gap-3 lg:flex">
                            <a href="{{ route('account.wishlist') }}" class="rounded-full px-3 py-2 text-sm font-semibold text-mahreen-text/70 transition hover:bg-white hover:text-mahreen-primary">Wishlist</a>
                            <a href="{{ url('/cart') }}" class="rounded-full px-3 py-2 text-sm font-semibold text-mahreen-text/70 transition hover:bg-white hover:text-mahreen-primary">Cart</a>
                            @auth
                                <a href="{{ Auth::user()->isAdmin() ? url('/admin') : route('account.index') }}" class="mahreen-button-outline px-4 py-2">Account</a>
                            @else
                                <a href="{{ route('login') }}" class="mahreen-button px-4 py-2">Login</a>
                            @endauth
                        </div>

                        <button type="button" @click="open = ! open" class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-mahreen-secondary bg-white text-mahreen-text shadow-sm transition hover:border-mahreen-primary hover:text-mahreen-primary lg:hidden" :aria-expanded="open.toString()" aria-controls="mobile-menu">
                            <span class="sr-only">Toggle navigation</span>
                            <svg x-show="! open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M4 7h16M4 12h16M4 17h16" />
                            </svg>
                            <svg x-show="open" x-cloak class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                </div>

                <div id="mobile-menu" x-show="open" x-transition.origin.top x-cloak class="border-t border-mahreen-secondary bg-white lg:hidden">
                    <div class="mahreen-container py-5">
                        <nav class="grid gap-1 text-sm font-semibold text-mahreen-text/75" aria-label="Mobile navigation">
                            <a href="{{ route('home') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Home</a>
                            <a href="{{ url('/shop') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Shop</a>
                            <a href="{{ url('/shop?collection=new-arrival') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">New Arrival</a>
                            <a href="{{ url('/shop?collection=best-seller') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Best Seller</a>
                            <a href="{{ url('/about') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">About</a>
                            <a href="{{ url('/contact') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Contact</a>
                            <a href="{{ route('account.wishlist') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Wishlist</a>
                            <a href="{{ url('/cart') }}" class="rounded-xl px-3 py-3 transition hover:bg-mahreen-bg hover:text-mahreen-primary">Cart</a>
                        </nav>

                        <div class="mt-5 border-t border-mahreen-secondary pt-5">
                            @auth
                                <a href="{{ Auth::user()->isAdmin() ? url('/admin') : route('account.index') }}" class="mahreen-button w-full px-4 py-3">Account</a>
                            @else
                                <a href="{{ route('login') }}" class="mahreen-button w-full px-4 py-3">Login</a>
                            @endauth
                        </div>
                    </div>
                </div>
            </header>

            @isset($header)
                <section class="border-b border-mahreen-secondary bg-white/70">
                    <div class="mahreen-container py-7">
                        {{ $header }}
                    </div>
                </section>
            @endisset

            <main class="flex-1">
                @hasSection('content')
                    @yield('content')
                @else
                    {{ $slot ?? '' }}
                @endif
            </main>

            <footer class="border-t border-mahreen-secondary bg-mahreen-text text-white">
                <div class="mahreen-container py-12 lg:py-16">
                    <div class="grid gap-10 md:grid-cols-2 lg:grid-cols-[1.4fr_0.8fr_0.8fr_0.9fr]">
                        <div>
                            <a href="{{ route('home') }}" class="inline-flex items-center gap-3">
                                <span class="flex h-10 w-10 items-center justify-center rounded-full bg-mahreen-primary text-sm font-bold text-white">M</span>
                                <span class="text-xl font-semibold tracking-[0.08em]">Mahreen</span>
                            </a>
                            <p class="mt-5 max-w-md text-sm leading-7 text-white/68">
                                Mahreen menghadirkan footwear wanita dengan garis desain lembut, premium, dan nyaman untuk menemani langkah harian, momen kerja, hingga acara istimewa.
                            </p>
                            <a href="https://wa.me/6281200001001" class="mt-6 inline-flex items-center justify-center rounded-full bg-white px-5 py-3 text-sm font-bold text-mahreen-text transition hover:bg-mahreen-secondary">
                                Chat via WhatsApp
                            </a>
                        </div>

                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-mahreen-secondary">Menu</h2>
                            <div class="mt-5 grid gap-3 text-sm text-white/68">
                                <a href="{{ route('home') }}" class="transition hover:text-white">Home</a>
                                <a href="{{ url('/shop') }}" class="transition hover:text-white">Shop</a>
                                <a href="{{ url('/about') }}" class="transition hover:text-white">About</a>
                                <a href="{{ url('/contact') }}" class="transition hover:text-white">Contact</a>
                            </div>
                        </div>

                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-mahreen-secondary">Kategori</h2>
                            <div class="mt-5 grid gap-3 text-sm text-white/68">
                                <a href="{{ url('/shop?category=heels') }}" class="transition hover:text-white">Heels</a>
                                <a href="{{ url('/shop?category=flats') }}" class="transition hover:text-white">Flats</a>
                                <a href="{{ url('/shop?category=sandals') }}" class="transition hover:text-white">Sandals</a>
                                <a href="{{ url('/shop?category=sneakers') }}" class="transition hover:text-white">Sneakers</a>
                            </div>
                        </div>

                        <div>
                            <h2 class="text-sm font-bold uppercase tracking-[0.18em] text-mahreen-secondary">Customer Care</h2>
                            <div class="mt-5 grid gap-3 text-sm text-white/68">
                                <a href="{{ url('/contact') }}" class="transition hover:text-white">Help Center</a>
                                <a href="{{ url('/shipping') }}" class="transition hover:text-white">Shipping Info</a>
                                <a href="{{ url('/returns') }}" class="transition hover:text-white">Returns</a>
                                <a href="{{ url('/size-guide') }}" class="transition hover:text-white">Size Guide</a>
                            </div>

                            <div class="mt-7 flex gap-3" aria-label="Social media">
                                <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-xs font-bold text-white/70 transition hover:border-mahreen-primary hover:bg-mahreen-primary hover:text-white">IG</a>
                                <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-xs font-bold text-white/70 transition hover:border-mahreen-primary hover:bg-mahreen-primary hover:text-white">TT</a>
                                <a href="#" class="flex h-10 w-10 items-center justify-center rounded-full border border-white/15 text-xs font-bold text-white/70 transition hover:border-mahreen-primary hover:bg-mahreen-primary hover:text-white">FB</a>
                            </div>
                        </div>
                    </div>

                    <div class="mt-10 flex flex-col gap-3 border-t border-white/10 pt-6 text-xs text-white/52 sm:flex-row sm:items-center sm:justify-between">
                        <p>&copy; {{ date('Y') }} Mahreen. All rights reserved.</p>
                        <p>Premium footwear for modern women.</p>
                    </div>
                </div>
            </footer>

            <div x-show="toast.show" x-cloak x-transition:enter="transition ease-out duration-300" x-transition:enter-start="translate-y-3 opacity-0" x-transition:enter-end="translate-y-0 opacity-100" x-transition:leave="transition ease-in duration-200" x-transition:leave-start="translate-y-0 opacity-100" x-transition:leave-end="translate-y-3 opacity-0" class="fixed right-4 top-4 z-[90] w-[calc(100vw-2rem)] max-w-sm sm:right-6 sm:top-6">
                <div class="rounded-2xl border bg-white p-4 shadow-[0_24px_70px_rgba(43,38,35,0.16)]" :class="toast.type === 'error' ? 'border-red-200' : 'border-emerald-200'">
                    <div class="flex gap-3">
                        <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full" :class="toast.type === 'error' ? 'bg-red-50 text-red-600' : 'bg-emerald-50 text-emerald-700'">
                            <svg x-show="toast.type !== 'error'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m5 13 4 4L19 7" />
                            </svg>
                            <svg x-show="toast.type === 'error'" class="h-5 w-5" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4m0 4h.01M5 19h14L12 4 5 19Z" />
                            </svg>
                        </div>
                        <div class="min-w-0 flex-1">
                            <p class="text-sm font-extrabold text-mahreen-text" x-text="toast.type === 'error' ? 'Perlu diperiksa' : 'Berhasil'"></p>
                            <p class="mt-1 text-sm leading-6 text-mahreen-text/62" x-text="toast.message"></p>
                        </div>
                        <button type="button" @click="toast.show = false" class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-mahreen-text/45 transition hover:bg-mahreen-bg hover:text-mahreen-text">
                            <span class="sr-only">Tutup toast</span>
                            <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="m6 6 12 12M18 6 6 18" />
                            </svg>
                        </button>
                    </div>
                </div>
            </div>

            <div x-show="confirm.show" x-cloak class="fixed inset-0 z-[95]" aria-modal="true" role="dialog">
                <div x-show="confirm.show" x-transition.opacity class="absolute inset-0 bg-mahreen-text/45 backdrop-blur-sm"></div>
                <div class="absolute inset-0 flex items-end justify-center p-4 sm:items-center">
                    <div x-show="confirm.show" x-transition:enter="transition ease-out duration-250" x-transition:enter-start="translate-y-5 scale-95 opacity-0" x-transition:enter-end="translate-y-0 scale-100 opacity-100" x-transition:leave="transition ease-in duration-150" x-transition:leave-start="translate-y-0 scale-100 opacity-100" x-transition:leave-end="translate-y-5 scale-95 opacity-0" class="w-full max-w-md rounded-[1.5rem] border border-mahreen-secondary bg-white p-6 shadow-[0_30px_90px_rgba(43,38,35,0.22)]">
                        <div class="flex h-12 w-12 items-center justify-center rounded-full bg-red-50 text-red-600">
                            <svg class="h-6 w-6" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-9 0V5h6v2m-8 3 1 9h8l1-9" />
                            </svg>
                        </div>
                        <h2 class="mt-5 text-xl font-extrabold text-mahreen-text" x-text="confirm.title"></h2>
                        <p class="mt-2 text-sm leading-7 text-mahreen-text/62" x-text="confirm.message"></p>
                        <div class="mt-6 grid gap-3 sm:grid-cols-2">
                            <button type="button" @click="confirm.show = false" class="mahreen-button-outline min-h-12">Batal</button>
                            <button type="button" @click="confirmAction()" class="mahreen-button min-h-12 bg-red-600 shadow-[0_14px_32px_rgba(220,38,38,0.18)] hover:bg-red-700">Hapus</button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </body>
</html>
