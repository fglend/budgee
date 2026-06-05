<?php

namespace App\Filament\Resources\FinancialAccounts\Schemas;

use Filament\Infolists\Components\IconEntry;
use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class FinancialAccountInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('sync_id')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('institution_name')
                    ->placeholder('-'),
                TextEntry::make('account_type'),
                TextEntry::make('current_balance')
                    ->numeric(),
                TextEntry::make('credit_limit')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('billing_day')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('due_day')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('currency_code'),
                IconEntry::make('is_active')
                    ->boolean(),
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
