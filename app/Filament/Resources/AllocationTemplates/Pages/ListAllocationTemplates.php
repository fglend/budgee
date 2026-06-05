<?php

namespace App\Filament\Resources\AllocationTemplates\Pages;

use App\Filament\Resources\AllocationTemplates\AllocationTemplateResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListAllocationTemplates extends ListRecords
{
    protected static string $resource = AllocationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
