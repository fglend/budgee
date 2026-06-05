<?php

namespace App\Filament\Resources\Vaults\Schemas;

use Filament\Infolists\Components\TextEntry;
use Filament\Schemas\Schema;

class VaultInfolist
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextEntry::make('user.name')
                    ->label('User'),
                TextEntry::make('financialAccount.name')
                    ->label('Financial account')
                    ->placeholder('-'),
                TextEntry::make('sync_id')
                    ->placeholder('-'),
                TextEntry::make('name'),
                TextEntry::make('target_amount')
                    ->numeric()
                    ->placeholder('-'),
                TextEntry::make('current_amount')
                    ->numeric(),
                TextEntry::make('target_on')
                    ->date()
                    ->placeholder('-'),
                TextEntry::make('currency_code'),
                TextEntry::make('status'),
                TextEntry::make('color')
                    ->placeholder('-'),
                TextEntry::make('icon')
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
