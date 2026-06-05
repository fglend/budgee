<?php

namespace App\Filament\Resources\Transactions\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class TransactionInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('budgetPeriod.name')
                    ->label('Budget period')
                    ->placeholder('-'),
                TextEntry::make('budgetBucket.name')
                    ->label('Budget bucket')
                    ->placeholder('-'),
                TextEntry::make('budgetCategory.name')
                    ->label('Budget category')
                    ->placeholder('-'),
                TextEntry::make('financialAccount.name')
                    ->label('Financial account')
                    ->placeholder('-'),
                TextEntry::make('destinationFinancialAccount.name')
                    ->label('Destination financial account')
                    ->placeholder('-'),
                TextEntry::make('vault.name')
                    ->label('Vault')
                    ->placeholder('-'),
                TextEntry::make('sync_id')
                    ->placeholder('-'),
                TextEntry::make('transaction_type'),
                TextEntry::make('direction'),
                TextEntry::make('description'),
                TextEntry::make('amount')
                    ->numeric(),
                TextEntry::make('currency_code'),
                TextEntry::make('occurred_on')
                    ->date(),
                TextEntry::make('synced_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('created_at')
                    ->dateTime()
                    ->placeholder('-'),
                TextEntry::make('updated_at')
                    ->dateTime()
                    ->placeholder('-'),
            ]);
    }
}
