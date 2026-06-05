<?php

namespace App\Filament\Resources\FinancialAccounts\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Actions\ViewAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\SelectFilter;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class FinancialAccountsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('user.name')
                    ->label('User')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('institution_name')
                    ->searchable(),
                TextColumn::make('account_type')
                    ->label('Type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('current_balance')
                    ->money(fn ($record): string => $record->currency_code)
                    ->sortable(),
                TextColumn::make('credit_limit')
                    ->money(fn ($record): string => $record->currency_code)
                    ->sortable(),
                TextColumn::make('billing_day')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('due_day')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('currency_code')
                    ->searchable(),
                IconColumn::make('is_active')
                    ->boolean(),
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
                SelectFilter::make('account_type')
                    ->options([
                        'cash' => 'Cash',
                        'bank' => 'Bank',
                        'ewallet' => 'E-wallet',
                        'credit_card' => 'Credit card',
                        'loan' => 'Loan',
                        'investment' => 'Investment',
                        'other' => 'Other',
                    ]),
                TernaryFilter::make('is_active')
                    ->label('Active'),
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
