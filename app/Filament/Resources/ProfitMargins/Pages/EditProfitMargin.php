<?php

namespace App\Filament\Resources\ProfitMargins\Pages;

use App\Filament\Resources\ProfitMargins\ProfitMarginResource;
use Filament\Actions\DeleteAction;
use Filament\Resources\Pages\EditRecord;

class EditProfitMargin extends EditRecord
{
    protected static string $resource = ProfitMarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            DeleteAction::make(),
        ];
    }
}
