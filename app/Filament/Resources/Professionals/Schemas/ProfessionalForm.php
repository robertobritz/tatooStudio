<?php

namespace App\Filament\Resources\Professionals\Schemas;

use Filament\Forms\Components\Placeholder;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Schema;

class ProfessionalForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->components([
                TextInput::make('name')
                    ->label('Nome do Profissional')
                    ->required()
                    ->maxLength(150)
                    ->columnSpanFull(),

                TextInput::make('monthly_cost')
                    ->label('Custo Mensal Total (R$)')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->prefix('R$')
                    ->helperText('Pró-labore + encargos e benefícios'),

                TextInput::make('monthly_billable_hours')
                    ->label('Horas Faturáveis no Mês')
                    ->required()
                    ->numeric()
                    ->minValue(0.01)
                    ->maxValue(744)
                    ->suffix('h')
                    ->helperText('Máximo: 744h (31 dias × 24h)'),

                TextInput::make('hourly_cost')
                    ->label('Custo por Hora (R$)')
                    ->prefix('R$')
                    ->readOnly()
                    ->numeric()
                    ->helperText('Calculado automaticamente: Custo Mensal ÷ Horas'),

                Toggle::make('is_active')
                    ->label('Ativo')
                    ->default(true),

                Placeholder::make('aviso')
                    ->label('')
                    ->content('⚠️ Profissionais administrativos (que não vendem hora) devem ser lançados como Despesa Fixa.')
                    ->columnSpanFull(),
            ]);
    }
}
