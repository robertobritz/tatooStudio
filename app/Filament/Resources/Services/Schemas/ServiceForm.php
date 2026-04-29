<?php

namespace App\Filament\Resources\Services\Schemas;

use App\Models\Material;
use App\Models\MeasureUnit;
use App\Models\Professional;
use Filament\Forms\Components\Component;
use Filament\Forms\Components\Repeater;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\Textarea;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Components\Toggle;
use Filament\Schemas\Components\Section;
use Filament\Schemas\Components\Wizard;
use Filament\Schemas\Components\Wizard\Step;
use Filament\Schemas\Schema;

class ServiceForm
{
    public static function configure(Schema $schema): Schema
    {
        return $schema
            ->columns(null)
            ->components([
                Wizard::make([
                    Step::make('informacoes-basicas')
                        ->label('1. Informações Básicas')
                        ->icon('heroicon-o-document-text')
                        ->schema([
                            TextInput::make('name')
                                ->label('Nome do Serviço')
                                ->required()
                                ->maxLength(200)
                                ->columnSpanFull(),

                            Textarea::make('description')
                                ->label('Descrição')
                                ->nullable()
                                ->rows(3)
                                ->columnSpanFull(),

                            Section::make('Cenários de Margem de Lucro')
                                ->description('Defina até 3 cenários para comparar preços de venda.')
                                ->columns(3)
                                ->schema([
                                    Select::make('margin_scenario_1_id')
                                        ->label('Cenário 1 (obrigatório)')
                                        ->relationship('marginScenario1', 'name')
                                        ->required()
                                        ->searchable()
                                        ->preload()
                                        ->createOptionForm(self::profitMarginForm())
                                        ->createOptionModalHeading('Novo Cenário de Margem'),

                                    Select::make('margin_scenario_2_id')
                                        ->label('Cenário 2 (opcional)')
                                        ->relationship('marginScenario2', 'name')
                                        ->nullable()
                                        ->searchable()
                                        ->preload()
                                        ->createOptionForm(self::profitMarginForm())
                                        ->createOptionModalHeading('Novo Cenário de Margem'),

                                    Select::make('margin_scenario_3_id')
                                        ->label('Cenário 3 (opcional)')
                                        ->relationship('marginScenario3', 'name')
                                        ->nullable()
                                        ->searchable()
                                        ->preload()
                                        ->createOptionForm(self::profitMarginForm())
                                        ->createOptionModalHeading('Novo Cenário de Margem'),
                                ]),

                            Toggle::make('is_active')
                                ->label('Serviço Ativo')
                                ->default(true),
                        ]),

                    Step::make('materiais')
                        ->label('2. Materiais e Insumos')
                        ->icon('heroicon-o-beaker')
                        ->schema([
                            Repeater::make('serviceMaterials')
                                ->label('Materiais e Insumos')
                                ->relationship()
                                ->schema([
                                    Select::make('material_id')
                                        ->label('Material')
                                        ->options(
                                            fn () => Material::where('is_active', true)
                                                ->with('measureUnit')
                                                ->get()
                                                ->mapWithKeys(fn ($m) => [
                                                    $m->id => "{$m->name} ({$m->measureUnit?->abbreviation}) — R\$ {$m->unit_cost}/un",
                                                ])
                                        )
                                        ->required()
                                        ->searchable()
                                        ->columnSpan(2)
                                        ->createOptionModalHeading('Novo Material')
                                        ->createOptionForm(self::materialForm())
                                        ->createOptionUsing(function (array $data): int {
                                            return Material::create($data)->id;
                                        }),

                                    TextInput::make('quantity')
                                        ->label('Quantidade')
                                        ->numeric()
                                        ->minValue(0.0001)
                                        ->required()
                                        ->step(0.0001),
                                ])
                                ->columns(3)
                                ->addActionLabel('Adicionar Material')
                                ->reorderable(false)
                                ->defaultItems(0),
                        ]),

                    Step::make('mao-de-obra')
                        ->label('3. Mão de Obra')
                        ->icon('heroicon-o-user-group')
                        ->schema([
                            Repeater::make('serviceProfessionals')
                                ->label('Profissionais')
                                ->relationship()
                                ->schema([
                                    Select::make('professional_id')
                                        ->label('Profissional')
                                        ->options(
                                            fn () => Professional::where('is_active', true)
                                                ->get()
                                                ->mapWithKeys(fn ($p) => [
                                                    $p->id => "{$p->name} — R\$ {$p->hourly_cost}/h",
                                                ])
                                        )
                                        ->required()
                                        ->searchable()
                                        ->columnSpan(2)
                                        ->createOptionModalHeading('Novo Profissional')
                                        ->createOptionForm(self::professionalForm())
                                        ->createOptionUsing(function (array $data): int {
                                            return Professional::create($data)->id;
                                        }),

                                    TextInput::make('hours')
                                        ->label('Horas')
                                        ->numeric()
                                        ->minValue(0.01)
                                        ->required()
                                        ->step(0.25)
                                        ->suffix('h'),
                                ])
                                ->columns(3)
                                ->addActionLabel('Adicionar Profissional')
                                ->reorderable(false)
                                ->defaultItems(0),
                        ]),

                    Step::make('resumo')
                        ->label('4. Revisão')
                        ->icon('heroicon-o-check-circle')
                        ->schema([
                            Section::make('Revise as informações antes de salvar')
                                ->description(
                                    'Após salvar, o sistema calculará automaticamente os cenários de preço '
                                    .'com base nos materiais, mão de obra, despesas fixas e taxas variáveis cadastradas.'
                                )
                                ->schema([
                                    TextInput::make('name')
                                        ->label('Nome do Serviço')
                                        ->disabled(),
                                ]),
                        ]),
                ])
                    ->contained(false),
            ]);
    }

    /** @return array<Component> */
    private static function profitMarginForm(): array
    {
        return [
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
                ->suffix('%'),

            Toggle::make('is_default')
                ->label('Cenário Padrão')
                ->default(false),
        ];
    }

    /** @return array<Component> */
    private static function materialForm(): array
    {
        return [
            TextInput::make('name')
                ->label('Nome do Material')
                ->required()
                ->maxLength(150)
                ->columnSpanFull(),

            Select::make('measure_unit_id')
                ->label('Unidade de Medida')
                ->options(MeasureUnit::pluck('name', 'id'))
                ->required()
                ->searchable()
                ->createOptionModalHeading('Nova Unidade de Medida')
                ->createOptionForm([
                    TextInput::make('name')
                        ->label('Nome')
                        ->required()
                        ->maxLength(50),
                    TextInput::make('abbreviation')
                        ->label('Abreviação')
                        ->required()
                        ->maxLength(10),
                ])
                ->createOptionUsing(function (array $data): int {
                    return MeasureUnit::create($data)->id;
                }),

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

            Toggle::make('is_active')
                ->label('Ativo')
                ->default(true),
        ];
    }

    /** @return array<Component> */
    private static function professionalForm(): array
    {
        return [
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
                ->suffix('h'),

            Toggle::make('is_active')
                ->label('Ativo')
                ->default(true),
        ];
    }
}
