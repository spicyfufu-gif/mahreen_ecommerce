<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Addresses</p>
            <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">Alamat Pengiriman</h1>
            <p class="mt-1 text-sm text-mahreen-text/60">Simpan alamat customer agar checkout berikutnya lebih cepat.</p>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mahreen-container grid gap-6 lg:grid-cols-[16rem_minmax(0,1fr)]">
            @include('account.partials.nav')

            <div class="grid gap-6 xl:grid-cols-[minmax(0,1fr)_24rem]">
                <section class="mahreen-card p-4 sm:p-6">
                    <h2 class="text-xl font-bold text-mahreen-text">Alamat tersimpan</h2>

                    @if (session('status'))
                        <div class="mt-4 rounded-xl bg-mahreen-bg px-4 py-3 text-sm font-semibold text-mahreen-text">
                            {{ session('status') }}
                        </div>
                    @endif

                    <div class="mt-5 grid gap-3">
                        @forelse ($addresses as $address)
                            <article class="rounded-xl border border-mahreen-secondary p-4 transition duration-300 hover:border-mahreen-primary hover:bg-mahreen-bg">
                                <div class="flex flex-col gap-2 sm:flex-row sm:items-start sm:justify-between">
                                    <div>
                                        <div class="flex flex-wrap items-center gap-2">
                                            <h3 class="font-bold text-mahreen-text">{{ $address->receiver_name }}</h3>
                                            @if ($address->is_default)
                                                <x-badge variant="gold">Default</x-badge>
                                            @endif
                                        </div>
                                        <p class="mt-2 text-sm leading-7 text-mahreen-text/65">
                                            {{ $address->phone }}<br>
                                            {{ $address->full_address }}<br>
                                            {{ $address->district }}, {{ $address->city }}, {{ $address->province }} {{ $address->postal_code }}
                                        </p>
                                    </div>
                                </div>
                            </article>
                        @empty
                            <x-empty-state title="Belum ada alamat" description="Tambahkan alamat pengiriman pertama kamu lewat form di samping." />
                        @endforelse
                    </div>
                </section>

                <aside class="mahreen-card p-4 sm:p-6 xl:self-start">
                    <h2 class="text-xl font-bold text-mahreen-text">Tambah alamat</h2>

                    <form method="POST" action="{{ route('account.addresses.store') }}" class="mt-5 grid gap-4">
                        @csrf

                        <div>
                            <x-input-label for="receiver_name" value="Nama penerima" />
                            <x-text-input id="receiver_name" name="receiver_name" type="text" class="mt-1 block w-full" :value="old('receiver_name')" required />
                            <x-input-error :messages="$errors->get('receiver_name')" class="mt-2" />
                        </div>

                        <div>
                            <x-input-label for="phone" value="Nomor telepon" />
                            <x-text-input id="phone" name="phone" type="text" class="mt-1 block w-full" :value="old('phone')" required />
                            <x-input-error :messages="$errors->get('phone')" class="mt-2" />
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <x-input-label for="province" value="Provinsi" />
                                <x-text-input id="province" name="province" type="text" class="mt-1 block w-full" :value="old('province')" required />
                                <x-input-error :messages="$errors->get('province')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="city" value="Kota" />
                                <x-text-input id="city" name="city" type="text" class="mt-1 block w-full" :value="old('city')" required />
                                <x-input-error :messages="$errors->get('city')" class="mt-2" />
                            </div>
                        </div>

                        <div class="grid gap-4 sm:grid-cols-2 xl:grid-cols-1">
                            <div>
                                <x-input-label for="district" value="Kecamatan" />
                                <x-text-input id="district" name="district" type="text" class="mt-1 block w-full" :value="old('district')" required />
                                <x-input-error :messages="$errors->get('district')" class="mt-2" />
                            </div>
                            <div>
                                <x-input-label for="postal_code" value="Kode pos" />
                                <x-text-input id="postal_code" name="postal_code" type="text" class="mt-1 block w-full" :value="old('postal_code')" required />
                                <x-input-error :messages="$errors->get('postal_code')" class="mt-2" />
                            </div>
                        </div>

                        <div>
                            <x-input-label for="full_address" value="Alamat lengkap" />
                            <textarea id="full_address" name="full_address" rows="4" class="mt-1 block w-full rounded-xl border-mahreen-secondary shadow-sm focus:border-mahreen-primary focus:ring-mahreen-primary" required>{{ old('full_address') }}</textarea>
                            <x-input-error :messages="$errors->get('full_address')" class="mt-2" />
                        </div>

                        <label class="inline-flex items-center gap-3 text-sm font-semibold text-mahreen-text/70">
                            <input type="checkbox" name="is_default" value="1" class="rounded border-mahreen-secondary text-mahreen-primary focus:ring-mahreen-primary" @checked(old('is_default'))>
                            Jadikan alamat utama
                        </label>

                        <button type="submit" class="mahreen-button w-full">Simpan Alamat</button>
                    </form>
                </aside>
            </div>
        </div>
    </div>
</x-app-layout>
