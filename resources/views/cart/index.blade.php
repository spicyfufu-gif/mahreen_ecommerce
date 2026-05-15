<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Shopping Cart</p>
                <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Cart kamu</h1>
                <p class="mt-1 text-sm text-mahreen-text/60">{{ $items->count() }} item siap untuk checkout.</p>
            </div>
            <a href="{{ route('shop.index') }}" class="mahreen-button-outline px-5 py-2">Continue Shopping</a>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
    @endphp

    <div class="py-10">
        <div class="mahreen-container">
            @if (session('status'))
                <div class="mahreen-alert mahreen-alert-success mb-6">
                    {{ session('status') }}
                </div>
            @endif

            @if ($items->isEmpty())
                <x-empty-state
                    title="Cart masih kosong"
                    description="Temukan koleksi Mahreen favoritmu dan tambahkan ke cart sebelum checkout."
                    action="Belanja Sekarang"
                    :href="route('shop.index')"
                />
            @else
                <div class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">
                    <section class="space-y-4">
                        @foreach ($items as $item)
                            @php
                                $product = $item->product;
                                $variant = $item->variant;
                                $images = is_array($product->images) ? $product->images : [];
                                $image = $images[0] ?? null;
                                $imageExists = $image && file_exists(public_path('storage/'.$image));
                                $price = (float) ($product->discount_price ?: $product->price);
                                $subtotalItem = $price * $item->quantity;
                            @endphp

                            <article class="mahreen-card mahreen-card-hover p-4 sm:p-5">
                                <div class="grid gap-4 sm:grid-cols-[7rem_1fr]">
                                    <a href="{{ route('products.show', $product->slug) }}" class="block overflow-hidden rounded-2xl bg-mahreen-secondary/70">
                                        <span class="block aspect-square">
                                            @if ($imageExists)
                                                <img src="{{ asset('storage/'.$image) }}" alt="{{ $product->name }}" loading="lazy" decoding="async" class="h-full w-full object-cover">
                                            @else
                                                <span class="flex h-full w-full items-center justify-center bg-gradient-to-br from-mahreen-secondary via-mahreen-bg to-white">
                                                    <span class="h-10 w-16 rounded-t-full border-b-[7px] border-mahreen-primary/70"></span>
                                                </span>
                                            @endif
                                        </span>
                                    </a>

                                    <div class="min-w-0">
                                        <div class="flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
                                            <div>
                                                <p class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-primary">{{ $product->category->name ?? 'Mahreen' }}</p>
                                                <h2 class="mt-2 text-lg font-bold leading-6 text-mahreen-text">
                                                    <a href="{{ route('products.show', $product->slug) }}" class="transition hover:text-mahreen-primary">{{ $product->name }}</a>
                                                </h2>
                                                <div class="mt-3 flex flex-wrap gap-2 text-xs font-bold text-mahreen-text/62">
                                                    <span class="rounded-full bg-mahreen-bg px-3 py-1">Size {{ $variant->size }}</span>
                                                    <span class="rounded-full bg-mahreen-bg px-3 py-1">{{ $variant->color }}</span>
                                                    <span class="rounded-full bg-mahreen-bg px-3 py-1">{{ $variant->stock }} stock</span>
                                                </div>
                                            </div>

                                            <div class="text-left sm:text-right">
                                                <p class="text-sm font-bold text-mahreen-text">{{ $formatCurrency($price) }}</p>
                                                @if ($product->discount_price)
                                                    <p class="mt-1 text-xs font-semibold text-mahreen-text/40 line-through">{{ $formatCurrency((float) $product->price) }}</p>
                                                @endif
                                            </div>
                                        </div>

                                        <div class="mt-5 flex flex-col gap-4 sm:flex-row sm:items-end sm:justify-between">
                                            <form method="POST" action="{{ route('cart.items.update', $item->id) }}" class="flex flex-col gap-2">
                                                @csrf
                                                @method('PATCH')
                                                <label for="quantity-{{ $item->id }}" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Quantity</label>
                                                <div class="flex gap-2">
                                                    <input id="quantity-{{ $item->id }}" name="quantity" type="number" min="1" max="{{ $variant->stock }}" value="{{ old('quantity', $item->quantity) }}" class="h-11 w-24 rounded-full border-mahreen-secondary bg-white px-4 text-sm font-bold text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
                                                    <button type="submit" class="mahreen-button-outline px-4 py-2">Update</button>
                                                </div>
                                                @error('quantity_'.$item->id)
                                                    <p class="text-sm font-semibold text-red-600">{{ $message }}</p>
                                                @enderror
                                            </form>

                                            <div class="flex items-center justify-between gap-4 sm:block sm:text-right">
                                                <div>
                                                    <p class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Subtotal</p>
                                                    <p class="mt-1 text-lg font-extrabold text-mahreen-text">{{ $formatCurrency($subtotalItem) }}</p>
                                                </div>
                                                <form method="POST" action="{{ route('cart.items.destroy', $item->id) }}" class="sm:mt-3" data-confirm="true" data-confirm-title="Remove item?" data-confirm-message="Produk ini akan dihapus dari cart kamu.">
                                                    @csrf
                                                    @method('DELETE')
                                                    <button type="submit" class="inline-flex items-center gap-2 rounded-full px-3 py-2 text-sm font-bold text-red-600 transition hover:bg-red-50">
                                                        <svg class="h-4 w-4" viewBox="0 0 24 24" fill="none" stroke="currentColor" aria-hidden="true">
                                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M6 7h12m-9 0V5h6v2m-8 3 1 9h8l1-9" />
                                                        </svg>
                                                        Remove
                                                    </button>
                                                </form>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </article>
                        @endforeach
                    </section>

                    <aside class="lg:sticky lg:top-24 lg:self-start">
                        <div class="mahreen-card p-5 sm:p-6">
                            <h2 class="text-xl font-bold text-mahreen-text">Cart Summary</h2>

                            <form method="POST" action="{{ route('cart.coupon.apply') }}" class="mt-5">
                                @csrf
                                <label for="coupon_code" class="text-xs font-bold uppercase tracking-[0.18em] text-mahreen-text/45">Coupon Code</label>
                                <div class="mt-3 flex gap-2">
                                    <input id="coupon_code" name="coupon_code" type="text" value="{{ old('coupon_code', $couponCode) }}" placeholder="MAHREEN10" class="min-w-0 flex-1 rounded-full border-mahreen-secondary bg-white px-4 py-3 text-sm font-semibold uppercase text-mahreen-text shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary">
                                    <button type="submit" class="mahreen-button px-5 py-3">Apply</button>
                                </div>
                                @error('coupon_code')
                                    <p class="mt-3 text-sm font-semibold text-red-600">{{ $message }}</p>
                                @enderror
                                @if ($couponMessage && ! $errors->has('coupon_code'))
                                    <p class="mt-3 text-sm font-semibold {{ $couponIsValid ? 'text-mahreen-primary' : 'text-red-600' }}">{{ $couponMessage }}</p>
                                @endif
                            </form>

                            @if ($couponCode !== '')
                                <form method="POST" action="{{ route('cart.coupon.remove') }}" class="mt-3" data-confirm="true" data-confirm-title="Remove coupon?" data-confirm-message="Coupon {{ $couponCode }} akan dihapus dari cart.">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="text-sm font-bold text-mahreen-primary transition hover:text-mahreen-text">Remove coupon {{ $couponCode }}</button>
                                </form>
                            @endif

                            <div class="mt-6 space-y-3 border-t border-mahreen-secondary pt-6 text-sm">
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Subtotal</span>
                                    <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $subtotal) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Discount coupon</span>
                                    <span class="font-bold text-mahreen-primary">-{{ $formatCurrency((float) $discount) }}</span>
                                </div>
                                <div class="flex justify-between gap-4">
                                    <span class="text-mahreen-text/62">Shipping fee</span>
                                    <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $shippingFee) }}</span>
                                </div>
                            </div>

                            <div class="mt-6 flex items-end justify-between gap-4 border-t border-mahreen-secondary pt-6">
                                <span class="text-sm font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Grand Total</span>
                                <span class="text-2xl font-extrabold text-mahreen-text">{{ $formatCurrency((float) $grandTotal) }}</span>
                            </div>

                            <a href="{{ route('checkout.index') }}" class="mahreen-button mt-6 min-h-12 w-full">Proceed to Checkout</a>

                            <div class="mt-5 rounded-2xl bg-mahreen-bg p-4 text-sm leading-6 text-mahreen-text/62">
                                Shipping dummy Rp 25.000. Coupon dihitung dari subtotal produk sebelum shipping.
                            </div>
                        </div>
                    </aside>
                </div>
            @endif
        </div>
    </div>
</x-app-layout>
