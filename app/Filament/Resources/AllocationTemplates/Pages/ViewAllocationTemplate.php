<?php

namespace App\Filament\Resources\AllocationTemplates\Pages;

use App\Filament\Resources\AllocationTemplates\AllocationTemplateResource;
use Filament\Actions\EditAction;
use Filament\Resources\Pages\ViewRecord;

class ViewAllocationTemplate extends ViewRecord
{
    protected static string $resource = AllocationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            EditAction::make(),
        ];
    }
}
