<?php

namespace App\Filament\Resources\Orders\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class OrderInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Order')
                    ->schema([
                        TextEntry::make('order_number')
                            ->label('Order number'),
                        TextEntry::make('user.name')
                            ->label('Customer'),
                        TextEntry::make('user.email')
                            ->label('Customer email'),
                        TextEntry::make('order_status')
                            ->badge(),
                        TextEntry::make('payment_method')
                            ->label('Payment method')
                            ->badge(),
                        TextEntry::make('payment_status')
                            ->label('Payment status')
                            ->badge(),
                        TextEntry::make('coupon_code')
                            ->placeholder('-'),
                        TextEntry::make('payment_reference')
                            ->placeholder('-'),
                    ])
                    ->columns(2),
                Section::make('Totals')
                    ->schema([
                        TextEntry::make('subtotal')
                            ->money('IDR'),
                        TextEntry::make('discount_total')
                            ->money('IDR'),
                        TextEntry::make('shipping_fee')
                            ->money('IDR'),
                        TextEntry::make('total_amount')
                            ->money('IDR'),
                    ])
                    ->columns(4),
                Section::make('Shipping')
                    ->schema([
                        TextEntry::make('shipping_address.receiver_name')
                            ->label('Receiver'),
                        TextEntry::make('shipping_address.phone')
                            ->label('Phone'),
                        TextEntry::make('shipping_address.email')
                            ->label('Email')
                            ->placeholder('-'),
                        TextEntry::make('shipping_address.city')
                            ->label('City'),
                        TextEntry::make('shipping_address.full_address')
                            ->label('Address')
                            ->columnSpanFull(),
                    ])
                    ->columns(2),
                Section::make('Items')
                    ->schema([
                        TextEntry::make('items_list')
                            ->state(fn ($record): string => $record->items
                                ->map(fn ($item): string => "{$item->product_name} ({$item->variant_size}, {$item->variant_color}) x {$item->quantity}")
                                ->implode("\n"))
                            ->listWithLineBreaks()
                            ->placeholder('-'),
                    ])
                    ->columnSpanFull(),
                Section::make('Notes')
                    ->schema([
                        TextEntry::make('notes')
                            ->placeholder('-')
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
