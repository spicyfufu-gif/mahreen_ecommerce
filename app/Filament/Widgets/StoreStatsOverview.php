<?php

namespace App\Filament\Widgets;

use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use Filament\Widgets\StatsOverviewWidget as BaseWidget;
use Filament\Widgets\StatsOverviewWidget\Stat;

class StoreStatsOverview extends BaseWidget
{
    protected ?string $pollingInterval = '30s';

    protected static ?int $sort = 1;

    protected function getStats(): array
    {
        $totalRevenue = (float) Order::query()->sum('total_amount');
        $totalOrders = Order::query()->count();
        $totalCustomers = User::query()->where('role', User::ROLE_CUSTOMER)->count();
        $totalProducts = Product::query()->count();

        return [
            Stat::make('Total revenue', 'Rp '.number_format($totalRevenue, 0, ',', '.'))
                ->description('Gross order value')
                ->descriptionIcon('heroicon-m-banknotes')
                ->color('primary'),
            Stat::make('Total orders', number_format($totalOrders, 0, ',', '.'))
                ->description('All checkout orders')
                ->descriptionIcon('heroicon-m-shopping-bag')
                ->color('info'),
            Stat::make('Total customers', number_format($totalCustomers, 0, ',', '.'))
                ->description('Registered customer accounts')
                ->descriptionIcon('heroicon-m-users')
                ->color('success'),
            Stat::make('Total products', number_format($totalProducts, 0, ',', '.'))
                ->description('Products in catalog')
                ->descriptionIcon('heroicon-m-squares-2x2')
                ->color('warning'),
        ];
    }
}
