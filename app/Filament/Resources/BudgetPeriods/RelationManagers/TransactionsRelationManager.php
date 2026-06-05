<?php

namespace App\Filament\Resources\BudgetPeriods\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\KeyValue;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class TransactionsRelationManager extends RelationManager
{
    protected static string $relationship = 'transactions';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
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
                TextInput::make('description')
                    ->required()
                    ->maxLength(180),
                TextInput::make('amount')
                    ->required()
                    ->numeric()
                    ->prefix('₱')
                    ->minValue(0),
                TextInput::make('currency_code')
                    ->required()
                    ->maxLength(3)
                    ->default('PHP'),
                DatePicker::make('occurred_on')
                    ->required(),
                KeyValue::make('meta'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('description')
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('budgetBucket.name')
                    ->searchable(),
                TextColumn::make('budgetCategory.name')
                    ->searchable(),
                TextColumn::make('financialAccount.name')
                    ->searchable(),
                TextColumn::make('destinationFinancialAccount.name')
                    ->searchable(),
                TextColumn::make('vault.name')
                    ->searchable(),
                TextColumn::make('transaction_type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('direction')
                    ->badge()
                    ->searchable(),
                TextColumn::make('description')
                    ->searchable(),
                TextColumn::make('amount')
                    ->money(fn ($record): string => $record->currency_code)
                    ->sortable(),
                TextColumn::make('currency_code')
                    ->searchable(),
                TextColumn::make('occurred_on')
                    ->date()
                    ->sortable(),
                TextColumn::make('created_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
                TextColumn::make('updated_at')
                    ->dateTime()
                    ->sortable()
                    ->toggleable(isToggledHiddenByDefault: true),
            ])
            ->filters([
                //
            ])
            ->headerActions([
                CreateAction::make(),
            ])
            ->recordActions([
                EditAction::make(),
                DeleteAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
