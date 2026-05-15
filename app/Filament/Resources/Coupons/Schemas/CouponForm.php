<?php

namespace App\Filament\Resources\Coupons\Schemas;

use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class CouponForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Coupon details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('code')
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                Select::make('type')
                                    ->required()
                                    ->options([
                                        'percentage' => 'Percentage',
                                        'fixed' => 'Fixed amount',
                                    ])
                                    ->native(false),
                            ]),
                        Grid::make(3)
                            ->schema([
                                TextInput::make('value')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0),
                                TextInput::make('minimum_purchase')
                                    ->label('Minimum purchase')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->default(0),
                                TextInput::make('max_discount')
                                    ->label('Max discount')
                                    ->numeric()
                                    ->minValue(0),
                            ]),
                        Grid::make(2)
                            ->schema([
                                DateTimePicker::make('expired_at')
                                    ->label('Expired at')
                                    ->seconds(false),
                                Toggle::make('is_active')
                                    ->label('Active')
                                    ->default(true)
                                    ->required(),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
