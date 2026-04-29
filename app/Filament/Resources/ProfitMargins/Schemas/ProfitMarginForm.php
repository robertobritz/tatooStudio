<?php

namespace App\Filament\Resources\ProfitMargins\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfitMarginForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome do Cenário')
                    ->required()
                    ->maxLength(100),

                TextInput::make('percentage')
                    ->label('Percentual de Margem (%)')
                    ->required()
                    ->numeric()
                    ->minValue(0)
                    ->maxValue(99.99)
                    ->step(0.01)
                    ->suffix('%')
                    ->helperText('Margem acima de 70% é muito agressiva — revise com cuidado.'),

                Toggle::make('is_default')
                    ->label('Cenário Padrão')
                    ->helperText('Apenas um cenário pode ser o padrão. Os demais serão desmarcados automaticamente.'),
            ]);
    }
}
