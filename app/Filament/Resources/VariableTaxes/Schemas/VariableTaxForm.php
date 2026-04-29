<?php

namespace App\Filament\Resources\VariableTaxes\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class VariableTaxForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome da Taxa')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),

                TextInput::make('percentage')
                    ->label('Percentual (%)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(100)
                    ->step(0.01)
                    ->suffix('%'),

                Toggle::make('is_active')
                    ->label('Ativa')
                    ->default(true),
            ]);
    }
}
