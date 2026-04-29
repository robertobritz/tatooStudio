<?php

namespace App\Filament\Resources\VariableTaxes\Pages;

use App\Filament\Resources\VariableTaxes\VariableTaxResource;
use Filament\Actions\CreateAction;
use Filament\Resources\Pages\ListRecords;

class ListVariableTaxes extends ListRecords
{
    protected static string $resource = VariableTaxResource::class;

    protected function getHeaderActions(): array
    {
        return [
            CreateAction::make(),
        ];
    }
}
