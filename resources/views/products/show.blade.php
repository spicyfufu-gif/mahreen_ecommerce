@extends('layouts.app')

@section('title', $product->name.' - Mahreen')
@section('meta_description', \Illuminate\Support\Str::limit($product->short_description ?: $product->description ?: 'Belanja '.$product->name.' dari Mahreen, footwear wanita premium dengan desain elegan dan nyaman.', 155))
@section('og_type', 'product')
@section('canonical', route('products.show', $product->slug))
@section('og_image', count($product->images ?? []) > 0 ? asset('storage/'.$product->images[0]) : asset('images/mahreen-og.svg'))

@section('content')
    @php
        $images = is_array($product->images) ? $product->images : [];
        $displayImages = count($images) > 0 ? $images : [null];
        $discountPrice = $product->discount_price;
        $currentPrice = $discountPrice ?: $product->price;
        $reviews = $product->reviews;
        $averageRating = $reviews->avg('rating');
        $isWishlisted = (bool) data_get($product, 'is_wishlisted', false);
        $colorMap = [
            'Black' => '#1f1a17',
            'Brown' => '#8a5a3c',
            'Champagne' => '#d9c08f',
            'Cream' => '#f1e4cf',
            'Grey' => '#9ca3af',
            'Ivory' => '#fff8e8',
            'Maroon' => '#7f1d1d',
            'Nude' => '#d9a98f',
            'Rose Gold' => '#b76e79',
            'Tan' => '#c79a63',
            'White' => '#ffffff',
        ];
    @endphp

    <section
        x-data="{
            images: @js($displayImages),
            selectedImage: @js($displayImages[0]),
            variants: @js($variantOptions),
            selectedSize: @js(old('size', '')),
            selectedColor: @js(old('color', '')),
            quantity: {{ (int) old('quantity', 1) }},
            get selectedVariant() {
                return this.variants.find((variant) => variant.size === this.selectedSize && variant.color === this.selectedColor) || null;
            },
            get stock() {
                return this.selectedVariant ? Number(this.selectedVariant.stock) : null;
            },
            get canAddToCart() {
                return this.selectedVariant && this.stock > 0 && this.quantity >= 1 && this.quantity <= this.stock;
            },
            increase() {
                if (this.stock === null || this.quantity < this.stock) this.quantity++;
            },
            decrease() {
                if (this.quantity > 1) this.quantity--;
            },
        }"
        class="bg-mahreen-bg"
    >
        <div class="mahreen-container py-8 sm:py-12">
            @if (session('status'))
                <div class="mahreen-alert mahreen-alert-success mb-6">
                    {{ session('status') }}
                </div>
            @endif

            <div class="grid gap-10 lg:grid-cols-[minmax(0,1fr)_28rem] xl:grid-cols-[minmax(0,1.08fr)_31rem]">
                <div class="min-w-0">
                    <div class="overflow-hidden rounded-[1.5rem] border border-mahreen-secondary/80 bg-white shadow-[0_22px_70px_rgba(43,38,35,0.08)]">
                        <div class="relative aspect-[4/5] bg-mahreen-secondary/70 sm:aspect-[5/4] lg:aspect-[4/5]">
                            @foreach ($displayImages as $image)
                                @php
                                    $imageExists = $image && file_exists(public_path('storage/'.$image));
                                @endphp
                                <template x-if="selectedImage === @js($image)">
                                    @if ($imageExists)
                                        <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" sizes="(min-width: 1024px) 58vw, 100vw" class="h-full w-full object-cover">
                                    @else
                                        <div class="flex h-full w-full items-center justify-center bg-gradient-to-br from-mahreen-secondary via-mahreen-bg to-white">
                                            <div class="h-28 w-52 rounded-t-full border-b-[14px] border-mahreen-primary/70"></div>
                                        </div>
                                    @endif
                                </template>
                            @endforeach

                            <div class="absolute left-4 top-4 flex flex-wrap gap-2">
                                @if ($product->is_new_arrival)
                                    <x-badge>New Arrival</x-badge>
                                @endif
                                @if ($product->is_best_seller)
                                    <x-badge variant="dark">Best Seller</x-badge>
                                @endif
                                @if ($discountPrice)
                                    <x-badge variant="sale">Sale</x-badge>
                                @endif
                            </div>
                        </div>
                    </div>

                    @if (count($displayImages) > 1)
                        <div class="mt-4 grid grid-cols-4 gap-3 sm:grid-cols-5">
                            @foreach ($displayImages as $image)
                                @php
                                    $imageExists = $image && file_exists(public_path('storage/'.$image));
                                @endphp
                                <button type="button" @click="selectedImage = @js($image)" class="overflow-hidden rounded-2xl border bg-white transition" :class="selectedImage === @js($image) ? 'border-mahreen-primary ring-2 ring-mahreen-primary/20' : 'border-mahreen-secondary hover:border-mahreen-primary'">
                                    <span class="sr-only">Lihat gambar {{ $loop->iteration }}</span>
                                    <span class="block aspect-square bg-mahreen-secondary/60">
                                        @if ($imageExists)
                                            <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }} thumbnail {{ $loop->iteration }}" loading="lazy" decoding="async" sizes="8rem" class="h-full w-full object-cover">
                                        @else
                                            <span class="flex h-full w-full items-center justify-center">
                                                <span class="h-8 w-14 rounded-t-full border-b-[6px] border-mahreen-primary/60"></span>
                                            </span>
                                        @endif
                                    </span>
                                </button>
                            @endforeach
                        </div>
                    @endif
                </div>

                <div class="min-w-0">
                    <div class="mahreen-card p-5 sm:p-6 lg:sticky lg:top-24">
                        <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">{{ $product->category->name ?? 'Mahreen' }}</p>
                        <h1 class="mt-3 text-3xl font-extrabold leading-tight text-mahreen-text sm:text-4xl">{{ $product->name }}</h1>

                        <div class="mt-4 flex flex-wrap items-end gap-3">
                            <p class="text-2xl font-extrabold text-mahreen-text">Rp {{ number_format((float) $currentPrice, 0, ',', '.') }}</p>
                            @if ($discountPrice)
                                <p class="text-base font-semibold text-mahreen-text/40 line-through">Rp {{ number_format((float) $product->price, 0, ',', '.') }}</p>
                            @endif
                        </div>

                        @if ($averageRating)
                            <p class="mt-3 text-sm font-semibold text-mahreen-text/64">{{ number_format($averageRating, 1) }}/5 dari {{ $reviews->count() }} review</p>
                        @endif

                        <p class="mt-5 text-sm leading-7 text-mahreen-text/66">{{ $product->short_description }}</p>

                        <div class="mt-5 grid grid-cols-3 gap-2 text-center text-xs font-bold text-mahreen-text/62">
                            <div class="rounded-2xl bg-mahreen-bg px-3 py-3">
                                <span class="block text-mahreen-primary">1-2 hari</span>
                                <span class="mt-1 block">dikirim</span>
                            </div>
                            <div class="rounded-2xl bg-mahreen-bg px-3 py-3">
                                <span class="block text-mahreen-primary">7 hari</span>
                                <span class="mt-1 block">exchange</span>
                            </div>
                            <div class="rounded-2xl bg-mahreen-bg px-3 py-3">
                                <span class="block text-mahreen-primary">Premium</span>
                                <span class="mt-1 block">packing</span>
                            </div>
                        </div>

                        <form method="POST" action="{{ route('cart.add') }}" class="mt-7 space-y-6">
                            @csrf
                            <input type="hidden" name="product_id" value="{{ $product->id }}">

                            <div>
                                <div class="flex items-center justify-between gap-3">
                                    <label class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Size</label>
                                    <a href="#size-guide" class="text-xs font-bold text-mahreen-primary transition hover:text-mahreen-text">Size guide</a>
                                </div>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($sizes as $size)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="size" value="{{ $size }}" x-model="selectedSize" class="peer sr-only">
                                            <span class="inline-flex min-h-11 min-w-14 items-center justify-center rounded-full border border-mahreen-secondary bg-white px-4 text-sm font-bold text-mahreen-text/70 transition peer-checked:border-mahreen-primary peer-checked:bg-mahreen-primary peer-checked:text-white">{{ $size }}</span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('size')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div>
                                <label class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Warna</label>
                                <div class="mt-3 flex flex-wrap gap-2">
                                    @foreach ($colors as $color)
                                        <label class="cursor-pointer">
                                            <input type="radio" name="color" value="{{ $color }}" x-model="selectedColor" class="peer sr-only">
                                            <span class="inline-flex min-h-11 items-center gap-2 rounded-full border border-mahreen-secondary bg-white px-4 text-sm font-bold text-mahreen-text/70 transition peer-checked:border-mahreen-primary peer-checked:bg-mahreen-secondary">
                                                <span class="h-4 w-4 rounded-full border border-mahreen-text/10" style="background-color: {{ $colorMap[$color] ?? '#E8D8CC' }}"></span>
                                                {{ $color }}
                                            </span>
                                        </label>
                                    @endforeach
                                </div>
                                @error('color')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="rounded-2xl bg-mahreen-bg px-4 py-3 text-sm font-semibold text-mahreen-text/70">
                                <template x-if="! selectedSize || ! selectedColor">
                                    <span>Pilih size dan warna untuk melihat stok.</span>
                                </template>
                                <template x-if="selectedSize && selectedColor && ! selectedVariant">
                                    <span>Kombinasi size dan warna tidak tersedia.</span>
                                </template>
                                <template x-if="selectedVariant && stock > 0">
                                    <span><span x-text="stock"></span> stok tersedia</span>
                                </template>
                                <template x-if="selectedVariant && stock < 1">
                                    <span>Stok varian ini sedang habis.</span>
                                </template>
                            </div>

                            @if ($errors->any())
                                <div class="rounded-2xl border border-red-200 bg-red-50 px-4 py-3 text-sm font-semibold text-red-700">
                                    {{ $errors->first() }}
                                </div>
                            @endif

                            <div>
                                <label for="quantity" class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Quantity</label>
                                <div class="mt-3 flex h-12 w-40 items-center justify-between rounded-full border border-mahreen-secondary bg-white px-2 shadow-sm">
                                    <button type="button" @click="decrease()" class="flex h-9 w-9 items-center justify-center rounded-full text-xl font-semibold text-mahreen-text transition hover:bg-mahreen-secondary">-</button>
                                    <input id="quantity" name="quantity" type="number" min="1" x-model.number="quantity" class="w-14 border-0 bg-transparent p-0 text-center text-sm font-bold text-mahreen-text focus:ring-0">
                                    <button type="button" @click="increase()" class="flex h-9 w-9 items-center justify-center rounded-full text-xl font-semibold text-mahreen-text transition hover:bg-mahreen-secondary">+</button>
                                </div>
                                @error('quantity')
                                    <p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="grid gap-3 sm:grid-cols-[1fr_auto]">
                                @auth
                                    <button type="submit" class="mahreen-button min-h-12 w-full disabled:cursor-not-allowed disabled:bg-mahreen-text/25" :disabled="! canAddToCart">Add to Cart</button>
                                @else
                                    <a href="{{ route('login') }}" class="mahreen-button min-h-12 w-full">Login untuk Add to Cart</a>
                                @endauth
                                @auth
                                    <button type="submit" form="wishlist-form" class="{{ $isWishlisted ? 'mahreen-button' : 'mahreen-button-outline' }} min-h-12 w-full px-5 sm:w-auto">
                                        {{ $isWishlisted ? 'Wishlisted' : 'Wishlist' }}
                                    </button>
                                @else
                                    <a href="{{ route('login') }}" class="mahreen-button-outline min-h-12 w-full px-5 sm:w-auto">Wishlist</a>
                                @endauth
                            </div>
                        </form>

                        @auth
                            <form id="wishlist-form" method="POST" action="{{ route('wishlist.toggle') }}" class="hidden">
                                @csrf
                                <input type="hidden" name="product_id" value="{{ $product->id }}">
                            </form>
                        @endauth

                        <div class="mt-6 grid gap-3 border-t border-mahreen-secondary pt-6">
                            <div class="rounded-2xl bg-mahreen-bg p-4">
                                <h2 class="text-sm font-bold text-mahreen-text">Pengiriman</h2>
                                <p class="mt-2 text-sm leading-6 text-mahreen-text/62">Dikirim dari Jakarta dalam 1-2 hari kerja dengan packing aman dan rapi.</p>
                            </div>
                            <div class="rounded-2xl bg-mahreen-bg p-4">
                                <h2 class="text-sm font-bold text-mahreen-text">Return & Exchange</h2>
                                <p class="mt-2 text-sm leading-6 text-mahreen-text/62">Penukaran size dapat diajukan maksimal 7 hari setelah produk diterima selama kondisi produk masih baru.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-14 grid gap-6 lg:grid-cols-[1fr_20rem]">
                <section class="mahreen-card p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">Description</p>
                    <h2 class="mt-3 text-2xl font-bold text-mahreen-text">Detail produk</h2>
                    <div class="mt-4 text-sm leading-8 text-mahreen-text/66">
                        {!! nl2br(e($product->description ?: $product->short_description)) !!}
                    </div>
                </section>

                <section id="size-guide" class="mahreen-card p-6">
                    <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">Size Guide</p>
                    <h2 class="mt-3 text-2xl font-bold text-mahreen-text">Panduan size</h2>
                    <div class="mt-5 overflow-hidden rounded-2xl border border-mahreen-secondary">
                        <div class="grid grid-cols-2 bg-mahreen-bg px-4 py-3 text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/50">
                            <span>EU</span>
                            <span>Length</span>
                        </div>
                        @foreach ([['36', '23 cm'], ['37', '23.5 cm'], ['38', '24 cm'], ['39', '24.5 cm'], ['40', '25 cm']] as [$size, $length])
                            <div class="grid grid-cols-2 border-t border-mahreen-secondary px-4 py-3 text-sm font-semibold text-mahreen-text/70">
                                <span>{{ $size }}</span>
                                <span>{{ $length }}</span>
                            </div>
                        @endforeach
                    </div>
                </section>
            </div>

            <section class="mahreen-card mt-8 p-6">
                <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">Reviews</p>
                        <h2 class="mt-3 text-2xl font-bold text-mahreen-text">Product review</h2>
                    </div>
                    @if ($averageRating)
                        <p class="text-sm font-bold text-mahreen-text">{{ number_format($averageRating, 1) }}/5 average rating</p>
                    @endif
                </div>

                @auth
                    <form method="POST" action="{{ route('products.reviews.store', $product->slug) }}" class="mt-6 grid gap-4 rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5 md:grid-cols-[10rem_1fr_auto] md:items-end">
                        @csrf
                        <div>
                            <label for="rating" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Rating</label>
                            <select id="rating" name="rating" class="mt-2 w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm font-semibold text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
                                @foreach ([5, 4, 3, 2, 1] as $rating)
                                    <option value="{{ $rating }}" @selected((int) old('rating', 5) === $rating)>{{ $rating }}/5</option>
                                @endforeach
                            </select>
                            @error('rating')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <div>
                            <label for="comment" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Review</label>
                            <input id="comment" name="comment" value="{{ old('comment') }}" maxlength="1000" class="mt-2 w-full rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary" placeholder="Bagikan pengalaman singkat kamu">
                            @error('comment')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                        </div>
                        <button type="submit" class="mahreen-button min-h-12 px-5">Kirim Review</button>
                    </form>
                @else
                    <div class="mt-6 rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5 text-sm font-semibold text-mahreen-text/70">
                        <a href="{{ route('login') }}" class="text-mahreen-primary hover:text-mahreen-text">Login</a> untuk menulis review produk.
                    </div>
                @endauth

                <div class="mt-6 grid gap-4 md:grid-cols-2">
                    @forelse ($reviews->take(4) as $review)
                        <article class="rounded-2xl border border-mahreen-secondary bg-mahreen-bg p-5">
                            <div class="flex items-center justify-between gap-3">
                                <h3 class="font-bold text-mahreen-text">{{ $review->user->name }}</h3>
                                <span class="text-sm font-bold text-mahreen-primary">{{ $review->rating }}/5</span>
                            </div>
                            <p class="mt-3 text-sm leading-7 text-mahreen-text/62">{{ $review->comment ?: 'Customer menyukai produk ini.' }}</p>
                        </article>
                    @empty
                        <x-empty-state class="md:col-span-2" title="Belum ada review" description="Review customer akan tampil di sini setelah produk mulai mendapatkan ulasan." />
                    @endforelse
                </div>
            </section>

            <section class="mt-14">
                <div class="flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                    <div>
                        <p class="text-xs font-bold uppercase tracking-[0.2em] text-mahreen-primary">You may also like</p>
                        <h2 class="mt-3 text-2xl font-bold text-mahreen-text">Related products</h2>
                    </div>
                    <x-button href="{{ route('shop.index', ['category' => $product->category?->slug]) }}" variant="outline">Lihat kategori</x-button>
                </div>

                <div class="mt-8 grid gap-5 sm:grid-cols-2 lg:grid-cols-4">
                    @forelse ($relatedProducts as $relatedProduct)
                        <x-product-card :product="$relatedProduct" />
                    @empty
                        <x-empty-state class="sm:col-span-2 lg:col-span-4" title="Belum ada related products" description="Produk lain dari kategori ini akan tampil otomatis saat tersedia." />
                    @endforelse
                </div>
            </section>
        </div>
    </section>
@endsection
