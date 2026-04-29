<?php

namespace App\Filament\Resources\Services\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Filters\TernaryFilter;
use Filament\Tables\Table;

class ServicesTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome do Serviço')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('marginScenario1.name')
                    ->label('Cenário 1')
                    ->badge()
                    ->color('success'),

                TextColumn::make('marginScenario2.name')
                    ->label('Cenário 2')
                    ->badge()
                    ->color('warning')
                    ->placeholder('—'),

                TextColumn::make('marginScenario3.name')
                    ->label('Cenário 3')
                    ->badge()
                    ->color('danger')
                    ->placeholder('—'),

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
