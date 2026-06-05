<?php

namespace App\Filament\Resources\BudgetPeriods\Schemas;

use Filament\Forms\Components\DatePicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BudgetPeriodForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Budget cycle')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('allocation_template_id')
                            ->relationship('allocationTemplate', 'name')
                            ->searchable()
                            ->preload(),
                        TextInput::make('name')
                            ->required()
                            ->maxLength(120),
                        Select::make('status')
                            ->options([
                                'draft' => 'Draft',
                                'active' => 'Active',
                                'closed' => 'Closed',
                                'archived' => 'Archived',
                            ])
                            ->required()
                            ->default('draft'),
                        DatePicker::make('starts_on')
                            ->required(),
                        DatePicker::make('ends_on')
                            ->required(),
                        TextInput::make('active_income_amount')
                            ->label('Active income')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->prefix('₱')
                            ->default(0),
                        TextInput::make('currency_code')
                            ->required()
                            ->maxLength(3)
                            ->default('PHP'),
                    ]),
            ]);
    }
}
