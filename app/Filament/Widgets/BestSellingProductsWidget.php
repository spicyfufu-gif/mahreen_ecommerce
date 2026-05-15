<?php

namespace App\Filament\Widgets;

use App\Models\Product;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;
use Filament\Widgets\TableWidget;
use Illuminate\Database\Eloquent\Builder;

class BestSellingProductsWidget extends TableWidget
{
    protected int | string | array $columnSpan = 'full';

    protected static ?int $sort = 3;

    public function table(Table $table): Table
    {
        return $table
            ->heading('Best selling products')
            ->query(fn (): Builder => Product::query()
                ->with('category')
                ->withSum('orderItems as sold_quantity', 'quantity')
                ->orderByDesc('sold_quantity')
                ->orderBy('name'))
            ->columns([
                TextColumn::make('name')
                    ->label('Product')
                    ->searchable()
                    ->sortable(),
                TextColumn::make('category.name')
                    ->label('Category')
                    ->sortable(),
                TextColumn::make('sold_quantity')
                    ->label('Sold')
                    ->numeric(decimalPlaces: 0)
                    ->sortable(),
                TextColumn::make('price')
                    ->label('Price')
                    ->money('IDR', locale: 'id')
                    ->sortable(),
                TextColumn::make('discount_price')
                    ->label('Sale price')
                    ->money('IDR', locale: 'id')
                    ->placeholder('-')
                    ->sortable(),
            ])
            ->defaultPaginationPageOption(5)
            ->paginated([5, 10, 25]);
    }
}
