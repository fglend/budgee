<?php

namespace App\Filament\Resources\FinancialAccounts\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class SnapshotsRelationManager extends RelationManager
{
    protected static string $relationship = 'snapshots';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('budget_period_id')
                    ->relationship('budgetPeriod', 'name')
                    ->searchable()
                    ->preload(),
                DatePicker::make('snapshot_on')
                    ->required(),
                TextInput::make('balance_amount')
                    ->required()
                    ->numeric()
                    ->prefix('₱')
                    ->default(0),
                TextInput::make('credit_utilized_amount')
                    ->numeric()
                    ->prefix('₱'),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('snapshot_on')
            ->columns([
                TextColumn::make('budgetPeriod.name')
                    ->searchable(),
                TextColumn::make('snapshot_on')
                    ->date()
                    ->sortable(),
                TextColumn::make('balance_amount')
                    ->money('PHP')
                    ->sortable(),
                TextColumn::make('credit_utilized_amount')
                    ->money('PHP')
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
