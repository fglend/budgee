<?php

namespace App\Filament\Resources\BudgetPeriods\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class BudgetPeriodInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('allocationTemplate.name')
                    ->label('Allocation template')
                    ->placeholder('-'),
                TextEntry::make('sync_id')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('starts_on')
                    ->date(),
                TextEntry::make('ends_on')
                    ->date(),
                TextEntry::make('active_income_amount')
                    ->numeric(),
                TextEntry::make('currency_code'),
                TextEntry::make('status'),
                TextEntry::make('closed_at')
                    ->dateTime()
                    ->placeholder('-'),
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
