<?php

namespace App\Filament\Resources\FinancialAccounts\Schemas;

use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class FinancialAccountForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Account')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(120),
                        TextInput::make('institution_name')
                            ->maxLength(120),
                        Select::make('account_type')
                            ->options([
                                'cash' => 'Cash',
                                'bank' => 'Bank',
                                'ewallet' => 'E-wallet',
                                'credit_card' => 'Credit card',
                                'loan' => 'Loan',
                                'investment' => 'Investment',
                                'other' => 'Other',
                            ])
                            ->required()
                            ->default('bank'),
                        TextInput::make('current_balance')
                            ->required()
                            ->numeric()
                            ->prefix('₱')
                            ->default(0),
                        TextInput::make('credit_limit')
                            ->numeric()
                            ->prefix('₱'),
                        TextInput::make('billing_day')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(31),
                        TextInput::make('due_day')
                            ->numeric()
                            ->minValue(1)
                            ->maxValue(31),
                        TextInput::make('currency_code')
                            ->required()
                            ->maxLength(3)
                            ->default('PHP'),
                        Toggle::make('is_active')
                            ->default(true),
                        KeyValue::make('meta')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
