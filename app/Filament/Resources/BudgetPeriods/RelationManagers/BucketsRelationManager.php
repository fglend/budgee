<?php

namespace App\Filament\Resources\BudgetPeriods\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class BucketsRelationManager extends RelationManager
{
    protected static string $relationship = 'buckets';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('allocation_template_item_id')
                    ->relationship('allocationTemplateItem', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(120),
                Select::make('bucket_type')
                    ->options([
                        'spending' => 'Spending',
                        'saving' => 'Saving',
                        'debt' => 'Debt',
                        'giving' => 'Giving',
                        'income_buffer' => 'Income buffer',
                        'custom' => 'Custom',
                    ])
                    ->required()
                    ->default('spending'),
                TextInput::make('percentage')
                    ->required()
                    ->numeric()
                    ->suffix('%')
                    ->minValue(0)
                    ->maxValue(100),
                TextInput::make('budgeted_amount')
                    ->required()
                    ->numeric()
                    ->prefix('₱')
                    ->default(0),
                ColorPicker::make('color'),
                TextInput::make('icon')
                    ->maxLength(80),
                TextInput::make('sort_order')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->default(0),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('allocationTemplateItem.name')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('bucket_type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('percentage')
                    ->numeric()
                    ->suffix('%')
                    ->sortable(),
                TextColumn::make('budgeted_amount')
                    ->money('PHP')
                    ->sortable(),
                TextColumn::make('color')
                    ->searchable(),
                TextColumn::make('icon')
                    ->searchable(),
                TextColumn::make('sort_order')
                    ->numeric()
                    ->sortable(),
                TextColumn::make('synced_at')
                    ->dateTime()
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
