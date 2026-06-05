<?php

namespace App\Filament\Resources\AllocationTemplates;

use App\Filament\Resources\AllocationTemplates\Pages\CreateAllocationTemplate;
use App\Filament\Resources\AllocationTemplates\Pages\EditAllocationTemplate;
use App\Filament\Resources\AllocationTemplates\Pages\ListAllocationTemplates;
use App\Filament\Resources\AllocationTemplates\Pages\ViewAllocationTemplate;
use App\Filament\Resources\AllocationTemplates\RelationManagers\ItemsRelationManager;
use App\Filament\Resources\AllocationTemplates\Schemas\AllocationTemplateForm;
use App\Filament\Resources\AllocationTemplates\Schemas\AllocationTemplateInfolist;
use App\Filament\Resources\AllocationTemplates\Tables\AllocationTemplatesTable;
use App\Models\AllocationTemplate;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class AllocationTemplateResource extends Resource
{
    protected static ?string $model = AllocationTemplate::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedAdjustmentsHorizontal;

    protected static string|UnitEnum|null $navigationGroup = 'Budgeting';

    protected static ?int $navigationSort = 10;

    protected static ?string $modelLabel = 'allocation template';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return AllocationTemplateForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return AllocationTemplateInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return AllocationTemplatesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            ItemsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListAllocationTemplates::route('/'),
            'create' => CreateAllocationTemplate::route('/create'),
            'view' => ViewAllocationTemplate::route('/{record}'),
            'edit' => EditAllocationTemplate::route('/{record}/edit'),
        ];
    }
}
