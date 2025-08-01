<?php

namespace App\Filament\Resources\CompanyQuarterResource\Pages;

use App\Filament\Resources\CompanyQuarterResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditCompanyQuarter extends EditRecord
{
    protected static string $resource = CompanyQuarterResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
