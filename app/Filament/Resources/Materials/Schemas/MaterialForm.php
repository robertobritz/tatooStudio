<?php

namespace App\Filament\Resources\Materials\Schemas;

use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class MaterialForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome do Material')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),

                Select::make('measure_unit_id')
                    ->label('Unidade de Medida')
                    ->relationship('measureUnit', 'name')
                    ->required()
                    ->searchable()
                    ->preload(),

                TextInput::make('reference_quantity')
                    ->label('Quantidade de Referência')
                    ->required()
                    ->numeric()
                    ->minValue(0.0001)
                    ->step(0.0001),

                TextInput::make('reference_price')
                    ->label('Preço de Referência (R$)')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->prefix('R$'),

                TextInput::make('unit_cost')
                    ->label('Custo por Unidade (R$)')
                    ->prefix('R$')
                    ->readOnly()
                    ->numeric()
                    ->helperText('Calculado automaticamente: Preço ÷ Quantidade'),

                Toggle::make('is_active')
                    ->label('Ativo')
                    ->default(true),
            ]);
    }
}
