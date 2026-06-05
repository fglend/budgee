<?php

namespace App\Filament\Resources\Vaults\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class VaultForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Savings goal')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('financial_account_id')
                            ->relationship('financialAccount', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(120),
                        Select::make('status')
                            ->options([
                                'active' => 'Active',
                                'paused' => 'Paused',
                                'completed' => 'Completed',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->default('active'),
                        TextInput::make('target_amount')
                            ->numeric()
                            ->prefix('₱'),
                        TextInput::make('current_amount')
                            ->required()
                            ->numeric()
                            ->prefix('₱')
                            ->default(0),
                        DatePicker::make('target_on'),
                        TextInput::make('currency_code')
                            ->required()
                            ->maxLength(3)
                            ->default('PHP'),
                        ColorPicker::make('color'),
                        TextInput::make('icon')
                            ->maxLength(80),
                    ]),
            ]);
    }
}
