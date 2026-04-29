<?php

namespace App\Filament\Resources\ProfitMargins\Pages;

use App\Filament\Resources\ProfitMargins\ProfitMarginResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListProfitMargins extends ListRecords
{
    protected static string $resource = ProfitMarginResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
