@extends('layouts.app')

@section('title', 'About Mahreen - Footwear Wanita Premium')
@section('meta_description', 'Kenali Mahreen, brand footwear wanita yang menghadirkan sepatu elegan, nyaman, dan mudah dipadukan untuk aktivitas modern.')
@section('canonical', route('about'))

@section('content')
    <section class="bg-white py-14 sm:py-20">
        <div class="mahreen-container grid gap-10 lg:grid-cols-[0.95fr_1.05fr] lg:items-center">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">About Mahreen</p>
                <h1 class="mt-3 text-4xl font-extrabold leading-tight text-mahreen-text sm:text-5xl">Footwear wanita untuk langkah yang tenang dan elegan.</h1>
                <p class="mt-5 text-sm leading-7 text-mahreen-text/65 sm:text-base">
                    Mahreen lahir untuk menghadirkan footwear wanita yang terasa nyaman dipakai, terlihat rapi, dan tetap mudah masuk ke gaya harian. Koleksi kami dirancang untuk kerja, acara, perjalanan santai, dan momen kecil yang tetap ingin terasa istimewa.
                </p>
            </div>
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
        </div>
    </section>

    <section class="py-14 sm:py-20">
        <div class="mahreen-container grid gap-4 sm:grid-cols-3">
            @foreach ([['Comfort', 'Bantalan lembut dan bentuk yang ramah untuk rutinitas panjang.'], ['Elegance', 'Siluet feminin dengan warna yang mudah dipadukan.'], ['Value', 'Tampilan premium dengan harga yang tetap approachable.']] as [$title, $description])
                <article class="rounded-2xl border border-mahreen-secondary bg-white p-6 shadow-sm">
                    <h2 class="text-lg font-bold text-mahreen-text">{{ $title }}</h2>
                    <p class="mt-3 text-sm leading-6 text-mahreen-text/62">{{ $description }}</p>
                </article>
            @endforeach
        </div>
    </section>
@endsection
