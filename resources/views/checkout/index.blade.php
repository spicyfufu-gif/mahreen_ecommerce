<x-app-layout>
    <x-slot name="header">
        <div class="flex flex-col gap-2 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Checkout</p>
                <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Lengkapi pesanan</h1>
                <p class="mt-1 text-sm text-mahreen-text/60">Pastikan alamat dan metode pembayaran sudah benar.</p>
            </div>
            <a href="{{ route('cart.index') }}" class="mahreen-button-outline px-5 py-2">Back to Cart</a>
        </div>
    </x-slot>

    @php
        $formatCurrency = fn (float $value): string => 'Rp '.number_format($value, 0, ',', '.');
        $fieldClass = 'mahreen-field mt-2 w-full rounded-2xl font-medium';
    @endphp

    <div class="py-10">
        <div class="mahreen-container">
            @if ($errors->any())
                <div class="mahreen-alert mahreen-alert-error mb-6">
                    {{ $errors->first() }}
                </div>
            @endif

            <form method="POST" action="{{ route('checkout.store') }}" class="grid gap-8 lg:grid-cols-[minmax(0,1fr)_24rem]">
                @csrf

                <section class="space-y-6">
                    <div class="mahreen-card p-5 sm:p-6">
                        <h2 class="text-xl font-bold text-mahreen-text">Shipping Address</h2>
                        <div class="mt-5 grid gap-4 sm:grid-cols-2">
                            <div>
                                <label for="receiver_name" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Nama penerima</label>
                                <input id="receiver_name" name="receiver_name" value="{{ old('receiver_name', Auth::user()->name) }}" class="{{ $fieldClass }}">
                                @error('receiver_name')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="phone" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Nomor WhatsApp</label>
                                <input id="phone" name="phone" value="{{ old('phone', Auth::user()->phone) }}" class="{{ $fieldClass }}">
                                @error('phone')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="email" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Email</label>
                                <input id="email" name="email" type="email" value="{{ old('email', Auth::user()->email) }}" class="{{ $fieldClass }}">
                                @error('email')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="province" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Provinsi</label>
                                <input id="province" name="province" value="{{ old('province') }}" class="{{ $fieldClass }}">
                                @error('province')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="city" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Kota</label>
                                <input id="city" name="city" value="{{ old('city') }}" class="{{ $fieldClass }}">
                                @error('city')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="district" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Kecamatan</label>
                                <input id="district" name="district" value="{{ old('district') }}" class="{{ $fieldClass }}">
                                @error('district')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div>
                                <label for="postal_code" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Kode pos</label>
                                <input id="postal_code" name="postal_code" value="{{ old('postal_code') }}" class="{{ $fieldClass }}">
                                @error('postal_code')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="full_address" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Alamat lengkap</label>
                                <textarea id="full_address" name="full_address" rows="4" class="{{ $fieldClass }}">{{ old('full_address') }}</textarea>
                                @error('full_address')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                            <div class="sm:col-span-2">
                                <label for="notes" class="text-xs font-bold uppercase tracking-[0.16em] text-mahreen-text/45">Catatan pesanan</label>
                                <textarea id="notes" name="notes" rows="3" class="{{ $fieldClass }}">{{ old('notes') }}</textarea>
                                @error('notes')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                            </div>
                        </div>
                    </div>

                    <div class="mahreen-card p-5 sm:p-6">
                        <h2 class="text-xl font-bold text-mahreen-text">Metode Pembayaran</h2>
                        <div class="mt-5 grid gap-3">
                            @foreach ([['bank_transfer', 'Bank Transfer', 'Order dibuat sebagai unpaid dan menunggu konfirmasi transfer.'], ['payment_gateway', 'Payment Gateway', 'Kami siapkan placeholder payment URL untuk simulasi pembayaran.']] as [$value, $label, $description])
                                <label class="cursor-pointer">
                                    <input type="radio" name="payment_method" value="{{ $value }}" class="peer sr-only" @checked(old('payment_method', 'bank_transfer') === $value)>
                                    <span class="flex items-start gap-3 rounded-2xl border border-mahreen-secondary bg-white p-4 shadow-sm transition duration-300 hover:-translate-y-0.5 hover:border-mahreen-primary peer-checked:border-mahreen-primary peer-checked:bg-mahreen-bg peer-checked:shadow-[0_16px_38px_rgba(201,143,143,0.12)]">
                                        <span class="mt-1 flex h-4 w-4 rounded-full border border-mahreen-secondary bg-white ring-4 ring-white peer-checked:border-mahreen-primary peer-checked:bg-mahreen-primary"></span>
                                        <span>
                                            <span class="block font-bold text-mahreen-text">{{ $label }}</span>
                                            <span class="mt-1 block text-sm leading-6 text-mahreen-text/60">{{ $description }}</span>
                                        </span>
                                    </span>
                                </label>
                            @endforeach
                        </div>
                        @error('payment_method')<p class="mt-2 text-sm font-semibold text-red-600">{{ $message }}</p>@enderror
                    </div>
                </section>

                <aside class="lg:sticky lg:top-24 lg:self-start">
                    <div class="mahreen-card p-5 sm:p-6">
                        <h2 class="text-xl font-bold text-mahreen-text">Order Summary</h2>
                        <div class="mt-5 divide-y divide-mahreen-secondary">
                            @foreach ($items as $item)
                                @php
                                    $price = (float) ($item->product->discount_price ?: $item->product->price);
                                @endphp
                                <div class="flex gap-4 py-4 first:pt-0">
                                    <div class="flex-1">
                                        <p class="font-bold text-mahreen-text">{{ $item->product->name }}</p>
                                        <p class="mt-1 text-sm text-mahreen-text/58">Size {{ $item->variant->size }} - {{ $item->variant->color }} x {{ $item->quantity }}</p>
                                    </div>
                                    <p class="text-sm font-bold text-mahreen-text">{{ $formatCurrency($price * $item->quantity) }}</p>
                                </div>
                            @endforeach
                        </div>

                        <div class="mt-2 space-y-3 border-t border-mahreen-secondary pt-5 text-sm">
                            <div class="flex justify-between gap-4">
                                <span class="text-mahreen-text/62">Subtotal</span>
                                <span class="font-bold text-mahreen-text">{{ $formatCurrency((float) $subtotal) }}</span>
                            </div>
                            <div class="flex justify-between gap-4">
                                <span class="text-mahreen-text/62">Coupon {{ $couponCode ?: '-' }}</span>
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
                        <button type="submit" class="mahreen-button mt-6 min-h-12 w-full">Place Order</button>
                    </div>
                </aside>
            </form>
        </div>
    </div>
</x-app-layout>
