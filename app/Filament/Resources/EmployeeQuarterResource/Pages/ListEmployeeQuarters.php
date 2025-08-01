<?php

namespace App\Filament\Resources\EmployeeQuarterResource\Pages;

use App\Filament\Resources\EmployeeQuarterResource;
use Filament\Actions;
use Filament\Resources\Pages\ListRecords;

class ListEmployeeQuarters extends ListRecords
{
    protected static string $resource = EmployeeQuarterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\CreateAction::make(),
        ];
    }
}
