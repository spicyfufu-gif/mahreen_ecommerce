<?php

namespace App\Filament\Resources\Products\Schemas;

use Filament\Forms\Components\FileUpload;
use Filament\Forms\Components\RichEditor;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Utilities\Set;
use Filament\Schemas\Schema;
use Illuminate\Support\Str;

class ProductForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Product details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                Select::make('category_id')
                                    ->label('Category')
                                    ->relationship('category', 'name')
                                    ->searchable()
                                    ->preload()
                                    ->required()
                                    ->exists('categories', 'id'),
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255)
                                    ->live(onBlur: true)
                                    ->afterStateUpdated(fn (Set $set, ?string $state) => $set('slug', Str::slug($state ?? ''))),
                                TextInput::make('slug')
                                    ->required()
                                    ->maxLength(255)
                                    ->alphaDash()
                                    ->unique(ignoreRecord: true),
                            ]),
                        Textarea::make('short_description')
                            ->rows(3)
                            ->maxLength(1000)
                            ->columnSpanFull(),
                        RichEditor::make('description')
                            ->maxLength(65535)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Pricing and media')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('price')
                                    ->required()
                                    ->numeric()
                                    ->minValue(0)
                                    ->prefix('Rp'),
                                TextInput::make('discount_price')
                                    ->label('Discount price')
                                    ->numeric()
                                    ->minValue(0)
                                    ->lte('price')
                                    ->prefix('Rp'),
                            ]),
                        FileUpload::make('images')
                            ->label('Images')
                            ->image()
                            ->multiple()
                            ->reorderable()
                            ->disk('public')
                            ->directory('products')
                            ->visibility('public')
                            ->maxFiles(8)
                            ->maxSize(2048)
                            ->columnSpanFull(),
                    ])
                    ->columnSpanFull(),
                Section::make('Catalog flags')
                    ->schema([
                        Grid::make(4)
                            ->schema([
                                Toggle::make('is_featured')
                                    ->label('Featured')
                                    ->default(false)
                                    ->required(),
                                Toggle::make('is_best_seller')
                                    ->label('Best seller')
                                    ->default(false)
                                    ->required(),
                                Toggle::make('is_new_arrival')
                                    ->label('New arrival')
                                    ->default(false)
                                    ->required(),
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
