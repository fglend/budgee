<?php

namespace App\Filament\Resources\BudgetCategories\Schemas;

use Filament\Forms\Components\ColorPicker;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Schema;

class BudgetCategoryForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                Section::make('Category')
                    ->columns(2)
                    ->schema([
                        Select::make('user_id')
                            ->relationship('user', 'name')
                            ->searchable()
                            ->preload()
                            ->required(),
                        Select::make('parent_id')
                            ->relationship('parent', 'name')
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
                        ColorPicker::make('color'),
                        TextInput::make('icon')
                            ->maxLength(80),
                        TextInput::make('sort_order')
                            ->required()
                            ->numeric()
                            ->minValue(0)
                            ->default(0),
                        Toggle::make('is_active')
                            ->default(true),
                    ]),
            ]);
    }
}
