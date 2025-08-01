<?php

namespace App\Filament\Resources\EmployeeQuarterResource\Pages;

use App\Filament\Resources\EmployeeQuarterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditEmployeeQuarter extends EditRecord
{
    protected static string $resource = EmployeeQuarterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
