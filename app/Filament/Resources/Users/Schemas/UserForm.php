<?php

namespace App\Filament\Resources\Users\Schemas;

use App\Models\User;
use Filament\Forms\Components\DateTimePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Grid;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class UserForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Customer details')
                    ->schema([
                        Grid::make(2)
                            ->schema([
                                TextInput::make('name')
                                    ->required()
                                    ->maxLength(255),
                                TextInput::make('email')
                                    ->label('Email address')
                                    ->email()
                                    ->required()
                                    ->maxLength(255)
                                    ->unique(ignoreRecord: true),
                                TextInput::make('phone')
                                    ->tel()
                                    ->maxLength(255),
                                Select::make('role')
                                    ->required()
                                    ->options([
                                        User::ROLE_CUSTOMER => 'Customer',
                                        User::ROLE_ADMIN => 'Admin',
                                    ])
                                    ->native(false),
                                DateTimePicker::make('email_verified_at')
                                    ->label('Email verified at')
                                    ->seconds(false),
                            ]),
                    ])
                    ->columnSpanFull(),
            ]);
    }
}
