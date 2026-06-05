<?php

namespace App\Filament\Resources\FinancialAccounts\RelationManagers;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\CreateAction;
use Filament\Actions\DeleteAction;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Resources\RelationManagers\RelationManager;
use Filament\Schemas\Schema;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class VaultsRelationManager extends RelationManager
{
    protected static string $relationship = 'vaults';

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('user_id')
                    ->relationship('user', 'name')
                    ->searchable()
                    ->preload()
                    ->required(),
                TextInput::make('name')
                    ->required()
                    ->maxLength(120),
                TextInput::make('target_amount')
                    ->numeric()
                    ->prefix('₱'),
                TextInput::make('current_amount')
                    ->required()
                    ->numeric()
                    ->prefix('₱')
                    ->default(0),
                DatePicker::make('target_on'),
                TextInput::make('currency_code')
                    ->required()
                    ->maxLength(3)
                    ->default('PHP'),
                Select::make('status')
                    ->options([
                        'active' => 'Active',
                        'paused' => 'Paused',
                        'completed' => 'Completed',
                        'archived' => 'Archived',
                    ])
                    ->required()
                    ->default('active'),
                ColorPicker::make('color'),
                TextInput::make('icon')
                    ->maxLength(80),
            ]);
    }

    public function table(Table $table): Table
    {
        return $table
            ->recordTitleAttribute('name')
            ->columns([
                TextColumn::make('user.name')
                    ->searchable(),
                TextColumn::make('name')
                    ->searchable(),
                TextColumn::make('target_amount')
                    ->money(fn ($record): string => $record->currency_code)
                    ->sortable(),
                TextColumn::make('current_amount')
                    ->money(fn ($record): string => $record->currency_code)
                    ->sortable(),
                TextColumn::make('target_on')
                    ->date()
                    ->sortable(),
                TextColumn::make('currency_code')
                    ->searchable(),
                TextColumn::make('status')
                    ->badge()
                    ->searchable(),
                TextColumn::make('color')
                    ->searchable(),
                TextColumn::make('icon')
                    ->searchable(),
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
