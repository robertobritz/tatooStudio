<?php

namespace App\Filament\Resources\FixedExpenses\Schemas;

use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class FixedExpenseForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome da Despesa')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),

                TextInput::make('monthly_value')
                    ->label('Valor Mensal (R$)')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->prefix('R$'),

                Toggle::make('is_active')
                    ->label('Ativa')
                    ->default(true),
            ]);
    }
}
