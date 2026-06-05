<?php

namespace App\Filament\Resources\Vaults;

use App\Filament\Resources\Vaults\Pages\CreateVault;
use App\Filament\Resources\Vaults\Pages\EditVault;
use App\Filament\Resources\Vaults\Pages\ListVaults;
use App\Filament\Resources\Vaults\Pages\ViewVault;
use App\Filament\Resources\Vaults\RelationManagers\RolloverRulesRelationManager;
use App\Filament\Resources\Vaults\Schemas\VaultForm;
use App\Filament\Resources\Vaults\Schemas\VaultInfolist;
use App\Filament\Resources\Vaults\Tables\VaultsTable;
use App\Models\Vault;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class VaultResource extends Resource
{
    protected static ?string $model = Vault::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedGift;

    protected static string|UnitEnum|null $navigationGroup = 'Goals';

    protected static ?int $navigationSort = 10;

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return VaultForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return VaultInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VaultsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            RolloverRulesRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVaults::route('/'),
            'create' => CreateVault::route('/create'),
            'view' => ViewVault::route('/{record}'),
            'edit' => EditVault::route('/{record}/edit'),
        ];
    }
}
