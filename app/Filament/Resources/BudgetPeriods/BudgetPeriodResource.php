<?php

namespace App\Filament\Resources\BudgetPeriods;

use App\Filament\Resources\BudgetPeriods\Pages\CreateBudgetPeriod;
use App\Filament\Resources\BudgetPeriods\Pages\EditBudgetPeriod;
use App\Filament\Resources\BudgetPeriods\Pages\ListBudgetPeriods;
use App\Filament\Resources\BudgetPeriods\Pages\ViewBudgetPeriod;
use App\Filament\Resources\BudgetPeriods\RelationManagers\BucketsRelationManager;
use App\Filament\Resources\BudgetPeriods\RelationManagers\TransactionsRelationManager;
use App\Filament\Resources\BudgetPeriods\Schemas\BudgetPeriodForm;
use App\Filament\Resources\BudgetPeriods\Schemas\BudgetPeriodInfolist;
use App\Filament\Resources\BudgetPeriods\Tables\BudgetPeriodsTable;
use App\Models\BudgetPeriod;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;
use UnitEnum;

class BudgetPeriodResource extends Resource
{
    protected static ?string $model = BudgetPeriod::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedCalendarDays;

    protected static string|UnitEnum|null $navigationGroup = 'Budgeting';

    protected static ?int $navigationSort = 30;

    protected static ?string $modelLabel = 'budget period';

    protected static ?string $recordTitleAttribute = 'name';

    public static function form(Schema $schema): Schema
    {
        return BudgetPeriodForm::configure($schema);
    }

    public static function infolist(Schema $schema): Schema
    {
        return BudgetPeriodInfolist::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return BudgetPeriodsTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            BucketsRelationManager::class,
            TransactionsRelationManager::class,
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListBudgetPeriods::route('/'),
            'create' => CreateBudgetPeriod::route('/create'),
            'view' => ViewBudgetPeriod::route('/{record}'),
            'edit' => EditBudgetPeriod::route('/{record}/edit'),
        ];
    }
}
