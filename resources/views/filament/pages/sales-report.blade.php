<x-filament-panels::page>
    @php
        $report = $this->reportData();
    @endphp

    <div class="grid gap-4 md:grid-cols-3">
        <x-filament::section>
            <div class="text-sm text-gray-500 dark:text-gray-400">Total revenue</div>
            <div class="mt-2 text-2xl font-semibold tracking-tight">
                {{ $this->formatRupiah($report['totalRevenue']) }}
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-sm text-gray-500 dark:text-gray-400">Total orders</div>
            <div class="mt-2 text-2xl font-semibold tracking-tight">
                {{ number_format($report['totalOrders'], 0, ',', '.') }}
            </div>
        </x-filament::section>

        <x-filament::section>
            <div class="text-sm text-gray-500 dark:text-gray-400">Average order value</div>
            <div class="mt-2 text-2xl font-semibold tracking-tight">
                {{ $this->formatRupiah($report['averageOrderValue']) }}
            </div>
        </x-filament::section>
    </div>

    <div class="grid gap-4 xl:grid-cols-2">
        <x-filament::section>
            <x-slot name="heading">Best selling products</x-slot>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10 dark:text-gray-400">
                        <tr>
                            <th class="px-3 py-2">Product</th>
                            <th class="px-3 py-2 text-right">Sold</th>
                            <th class="px-3 py-2 text-right">Revenue</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($report['bestSellingProducts'] as $product)
                            <tr>
                                <td class="px-3 py-2 font-medium">{{ $product->product_name }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format((int) $product->sold_quantity, 0, ',', '.') }}</td>
                                <td class="px-3 py-2 text-right">{{ $this->formatRupiah($product->revenue) }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-6 text-center text-gray-500 dark:text-gray-400" colspan="3">No order items yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>

        <x-filament::section>
            <x-slot name="heading">Monthly performance</x-slot>

            <div class="overflow-x-auto">
                <table class="w-full text-left text-sm">
                    <thead class="border-b border-gray-200 text-xs uppercase text-gray-500 dark:border-white/10 dark:text-gray-400">
                        <tr>
                            <th class="px-3 py-2">Month</th>
                            <th class="px-3 py-2 text-right">Revenue</th>
                            <th class="px-3 py-2 text-right">Orders</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-gray-100 dark:divide-white/10">
                        @forelse ($report['revenuePerMonth'] as $month => $revenue)
                            <tr>
                                <td class="px-3 py-2 font-medium">{{ $month }}</td>
                                <td class="px-3 py-2 text-right">{{ $this->formatRupiah($revenue) }}</td>
                                <td class="px-3 py-2 text-right">{{ number_format($report['ordersPerMonth']->get($month, 0), 0, ',', '.') }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td class="px-3 py-6 text-center text-gray-500 dark:text-gray-400" colspan="3">No orders yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </x-filament::section>
    </div>
</x-filament-panels::page>
