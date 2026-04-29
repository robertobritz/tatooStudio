<?php

namespace App\Filament\Resources\VariableTaxes\Pages;

use App\Filament\Resources\VariableTaxes\VariableTaxResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditVariableTax extends EditRecord
{
    protected static string $resource = VariableTaxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
