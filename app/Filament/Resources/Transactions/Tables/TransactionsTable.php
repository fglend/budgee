<?php

namespace App\Filament\Resources\Transactions\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Table;

class TransactionsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),
                TextColumn::make('budgetPeriod.name')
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
                    ->label('Type')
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
                SelectFilter::make('transaction_type')
                    ->options([
                        'income' => 'Income',
                        'expense' => 'Expense',
                        'transfer' => 'Transfer',
                        'savings_contribution' => 'Savings contribution',
                        'credit_payment' => 'Credit payment',
                        'adjustment' => 'Adjustment',
                        'rollover' => 'Rollover',
                    ]),
                SelectFilter::make('direction')
                    ->options([
                        'inflow' => 'Inflow',
                        'outflow' => 'Outflow',
                        'transfer' => 'Transfer',
                    ]),
            ])
            ->recordActions([
                ViewAction::make(),
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
