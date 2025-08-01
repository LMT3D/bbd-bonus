<?php

namespace App\Filament\Resources\BonusMultiplierTierResource\Pages;

use App\Filament\Resources\BonusMultiplierTierResource;
use Filament\Actions;
use Filament\Resources\Pages\EditRecord;

class EditBonusMultiplierTier extends EditRecord
{
    protected static string $resource = BonusMultiplierTierResource::class;

    protected function getHeaderActions(): array
    {
        return [
            Actions\DeleteAction::make(),
        ];
    }
}
