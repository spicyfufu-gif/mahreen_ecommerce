@extends('layouts.app')

@section('title', 'Contact Mahreen - Customer Care')
@section('meta_description', 'Hubungi customer care Mahreen untuk pertanyaan produk, size, pengiriman, return, dan bantuan order footwear wanita.')
@section('canonical', route('contact'))

@section('content')
    <section class="bg-white py-14 sm:py-20">
        <div class="mahreen-container grid gap-10 lg:grid-cols-[1fr_24rem]">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Contact</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight text-mahreen-text sm:text-5xl">Kami siap membantu pilihan Mahreen kamu.</h1>
                <p class="mt-5 max-w-2xl text-sm leading-7 text-mahreen-text/65 sm:text-base">
                    Tanyakan rekomendasi size, ketersediaan produk, status pengiriman, atau kebutuhan bantuan lain melalui customer care Mahreen.
                </p>

                <div class="mt-8 grid gap-4 sm:grid-cols-2">
                    <a href="https://wa.me/6281200001001" class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5 transition hover:border-mahreen-primary hover:bg-white">
                        <h2 class="font-bold text-mahreen-text">WhatsApp</h2>
                        <p class="mt-2 text-sm text-mahreen-text/62">+62 812 0000 1001</p>
                    </a>
                    <a href="mailto:hello@mahreen.test" class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5 transition hover:border-mahreen-primary hover:bg-white">
                        <h2 class="font-bold text-mahreen-text">Email</h2>
                        <p class="mt-2 text-sm text-mahreen-text/62">hello@mahreen.test</p>
                    </a>
                </div>
            </div>

            <aside class="rounded-[1.5rem] border border-mahreen-secondary bg-mahreen-bg p-6 shadow-sm lg:self-start">
                <h2 class="text-xl font-bold text-mahreen-text">Customer Care</h2>
                <div class="mt-5 space-y-4 text-sm leading-6 text-mahreen-text/65">
                    <p>Senin sampai Jumat, 09.00-17.00 WIB.</p>
                    <p>Order yang masuk sebelum pukul 14.00 diproses pada hari kerja yang sama selama stok tersedia.</p>
                    <p>Untuk bantuan return atau exchange, siapkan nomor order dan foto produk.</p>
                </div>
            </aside>
        </div>
    </section>
@endsection
