<?php

namespace App\Filament\Resources\Vaults\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class RolloverRulesRelationManager extends RelationManager
{
    protected static string $relationship = 'rolloverRules';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                Select::make('source_template_item_id')
                    ->relationship('sourceTemplateItem', 'name')
                    ->searchable()
                    ->preload(),
                Select::make('target_template_item_id')
                    ->relationship('targetTemplateItem', 'name')
                    ->searchable()
                    ->preload(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(140),
                Select::make('rollover_type')
                    ->options([
                        'surplus_to_bucket' => 'Surplus to bucket',
                        'surplus_to_vault' => 'Surplus to vault',
                        'carry_forward' => 'Carry forward',
                        'zero_out' => 'Zero out',
                    ])
                    ->required()
                    ->default('surplus_to_bucket'),
                TextInput::make('maximum_amount')
                    ->numeric()
                    ->prefix('₱'),
                Toggle::make('is_active')
                    ->default(true),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('sourceTemplateItem.name')
                    ->searchable(),
                TextColumn::make('targetTemplateItem.name')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('rollover_type')
                    ->badge()
                    ->searchable(),
                TextColumn::make('maximum_amount')
                    ->money('PHP')
                    ->sortable(),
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
