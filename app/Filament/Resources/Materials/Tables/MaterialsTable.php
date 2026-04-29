<?php

namespace App\Filament\Resources\Materials\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class MaterialsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('measureUnit.abbreviation')
                    ->label('Unidade')
                    ->badge()
                    ->sortable(),

                TextColumn::make('reference_quantity')
                    ->label('Qtd. Ref.')
                    ->numeric(decimalPlaces: 4)
                    ->sortable(),

                TextColumn::make('reference_price')
                    ->label('Preço Ref.')
                    ->money('BRL')
                    ->sortable(),

                TextColumn::make('unit_cost')
                    ->label('Custo/Unidade')
                    ->money('BRL')
                    ->sortable(),

                IconColumn::make('is_active')
                    ->label('Ativo')
                    ->boolean(),
            ])
            ->filters([
                TernaryFilter::make('is_active')->label('Ativo'),
            ])
            ->recordActions([
                EditAction::make(),
            ])
            ->toolbarActions([
                BulkActionGroup::make([
                    DeleteBulkAction::make(),
                ]),
            ]);
    }
}
