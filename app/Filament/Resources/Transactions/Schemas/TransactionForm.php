<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class TransactionForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Transaction')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        DatePicker::make('occurred_on')
                            ->required(),
                        TextInput::make('description')
                            ->required()
                            ->maxLength(180),
                        TextInput::make('amount')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('₱'),
                        Select::make('transaction_type')
                            ->options([
                                'income' => 'Income',
                                'expense' => 'Expense',
                                'transfer' => 'Transfer',
                                'savings_contribution' => 'Savings contribution',
                                'credit_payment' => 'Credit payment',
                                'adjustment' => 'Adjustment',
                                'rollover' => 'Rollover',
                            ])
                            ->required()
                            ->default('expense'),
                        Select::make('direction')
                            ->options([
                                'inflow' => 'Inflow',
                                'outflow' => 'Outflow',
                                'transfer' => 'Transfer',
                            ])
                            ->required()
                            ->default('outflow'),
                        Select::make('budget_period_id')
                            ->relationship('budgetPeriod', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('budget_bucket_id')
                            ->relationship('budgetBucket', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('budget_category_id')
                            ->relationship('budgetCategory', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('financial_account_id')
                            ->relationship('financialAccount', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('destination_financial_account_id')
                            ->relationship('destinationFinancialAccount', 'name')
                            ->searchable()
                            ->preload(),
                        Select::make('vault_id')
                            ->relationship('vault', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('currency_code')
                            ->required()
                            ->maxLength(3)
                            ->default('PHP'),
                        KeyValue::make('meta')
                            ->columnSpanFull(),
                    ]),
            ]);
    }
}
