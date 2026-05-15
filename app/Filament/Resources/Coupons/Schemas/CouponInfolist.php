<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class CouponInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('code'),
                TextEntry::make('type'),
                TextEntry::make('value')
                    ->money('IDR'),
                TextEntry::make('minimum_purchase')
                    ->label('Minimum purchase')
                    ->money('IDR'),
                TextEntry::make('max_discount')
                    ->label('Max discount')
                    ->money('IDR')
                    ->placeholder('-'),
                TextEntry::make('expired_at')
                    ->label('Expired at')
                    ->dateTime()
                    ->placeholder('-'),
                IconEntry::make('is_active')
                    ->label('Active')
                    ->boolean(),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
