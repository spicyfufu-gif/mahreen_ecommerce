<x-app-layout>
    <x-slot name="header">
        <div>
            <p class="text-xs font-bold uppercase tracking-[0.22em] text-mahreen-primary">Customer Area</p>
            <h1 class="mt-2 text-2xl font-semibold text-mahreen-text">{{ $title }}</h1>
        </div>
    </x-slot>

    <div class="py-10">
        <div class="mahreen-container">
            <x-empty-state :title="$title.' belum tersedia'" :description="$description" action="Kembali ke Shop" :href="route('shop.index')" />
        </div>
    </div>
</x-app-layout>
