<?php

namespace App\Filament\Resources\MeasureUnits\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Schemas\Schema;

class MeasureUnitForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome')
                    ->required()
                    ->maxLength(50)
                    ->unique(ignoreRecord: true),

                TextInput::make('abbreviation')
                    ->label('Abreviação')
                    ->required()
                    ->maxLength(10)
                    ->unique(ignoreRecord: true),
            ]);
    }
}
