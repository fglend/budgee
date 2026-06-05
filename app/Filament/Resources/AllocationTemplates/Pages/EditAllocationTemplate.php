<?php

namespace App\Filament\Resources\AllocationTemplates\Pages;

use App\Filament\Resources\AllocationTemplates\AllocationTemplateResource;
use Filament\Actions\DeleteAction;
use Filament\Actions\ViewAction;
use Filament\Resources\Pages\EditRecord;

class EditAllocationTemplate extends EditRecord
{
    protected static string $resource = AllocationTemplateResource::class;

    protected function getHeaderActions(): array
    {
        return [
            ViewAction::make(),
            DeleteAction::make(),
        ];
    }
}
