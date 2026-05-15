<?php

namespace App\Filament\Pages;

use App\Models\Order;
use App\Models\OrderItem;
use BackedEnum;
use Filament\Actions\Action;
use Filament\Pages\Page;
use Filament\Support\Icons\Heroicon;
use Illuminate\Support\Collection;
use Symfony\Component\HttpFoundation\StreamedResponse;
use UnitEnum;

class SalesReport extends Page
{
    protected string $view = 'filament.pages.sales-report';

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|UnitEnum|null $navigationGroup = 'Reports';

    protected static ?string $navigationLabel = 'Sales Report';

    protected static ?int $navigationSort = 1;

    public function getTitle(): string
    {
        return 'Sales Report';
    }

    protected function getHeaderActions(): array
    {
        return [
            Action::make('exportOrdersCsv')
                ->label('Export Orders CSV')
                ->icon('heroicon-m-arrow-down-tray')
                ->color('primary')
                ->action(fn (): StreamedResponse => $this->exportOrdersCsv()),
        ];
    }

    /**
     * @return array<string, mixed>
     */
    public function reportData(): array
    {
        $orders = Order::query()
            ->with('user')
            ->oldest('created_at')
            ->get();

        $totalRevenue = (float) $orders->sum('total_amount');
        $totalOrders = $orders->count();

        return [
            'totalRevenue' => $totalRevenue,
            'totalOrders' => $totalOrders,
            'averageOrderValue' => $totalOrders > 0 ? $totalRevenue / $totalOrders : 0,
            'bestSellingProducts' => $this->bestSellingProducts(),
            'revenuePerMonth' => $this->monthlyTotals($orders, 'total_amount'),
            'ordersPerMonth' => $this->monthlyCounts($orders),
        ];
    }

    public function formatRupiah(float|int|string|null $value): string
    {
        return 'Rp '.number_format((float) $value, 0, ',', '.');
    }

    /**
     * @return Collection<int, object>
     */
    private function bestSellingProducts(): Collection
    {
        return OrderItem::query()
            ->selectRaw('product_id, product_name, SUM(quantity) as sold_quantity, SUM(subtotal) as revenue')
            ->groupBy('product_id', 'product_name')
            ->orderByDesc('sold_quantity')
            ->limit(10)
            ->get();
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return Collection<string, float>
     */
    private function monthlyTotals(Collection $orders, string $column): Collection
    {
        return $orders
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m'))
            ->map(fn (Collection $monthlyOrders): float => (float) $monthlyOrders->sum($column));
    }

    /**
     * @param  Collection<int, Order>  $orders
     * @return Collection<string, int>
     */
    private function monthlyCounts(Collection $orders): Collection
    {
        return $orders
            ->groupBy(fn (Order $order): string => $order->created_at->format('Y-m'))
            ->map(fn (Collection $monthlyOrders): int => $monthlyOrders->count());
    }

    public function exportOrdersCsv(): StreamedResponse
    {
        $filename = 'mahreen-orders-'.now()->format('Ymd-His').'.csv';

        return response()->streamDownload(function (): void {
            $handle = fopen('php://output', 'w');

            fputcsv($handle, [
                'Order Number',
                'Customer',
                'Email',
                'Payment Method',
                'Payment Status',
                'Order Status',
                'Subtotal',
                'Discount Total',
                'Shipping Fee',
                'Total Amount',
                'Created At',
            ]);

            Order::query()
                ->with('user')
                ->latest()
                ->chunk(200, function (Collection $orders) use ($handle): void {
                    foreach ($orders as $order) {
                        fputcsv($handle, [
                            $order->order_number,
                            $order->user?->name,
                            $order->user?->email,
                            $order->payment_method,
                            $order->payment_status,
                            $order->order_status,
                            $order->subtotal,
                            $order->discount_total,
                            $order->shipping_fee,
                            $order->total_amount,
                            $order->created_at?->format('Y-m-d H:i:s'),
                        ]);
                    }
                });

            fclose($handle);
        }, $filename, [
            'Content-Type' => 'text/csv',
        ]);
    }
}
