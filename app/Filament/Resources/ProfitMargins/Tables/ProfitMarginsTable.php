<?php

namespace App\Filament\Resources\ProfitMargins\Tables;

use Filament\Actions\BulkActionGroup;
use Filament\Actions\DeleteBulkAction;
use Filament\Actions\EditAction;
use Filament\Tables\Columns\IconColumn;
use Filament\Tables\Columns\TextColumn;
use Filament\Tables\Table;

class ProfitMarginsTable
{
    public static function configure(Table $table): Table
    {
        return $table
            ->columns([
                TextColumn::make('name')
                    ->label('Nome')
                    ->searchable()
                    ->sortable(),

                TextColumn::make('percentage')
                    ->label('Margem')
                    ->formatStateUsing(fn (string $state): string => "{$state}%")
                    ->badge()
                    ->color(fn (string $state): string => match (true) {
                        $state <= 20 => 'warning',
                        $state <= 40 => 'success',
                        default => 'danger',
                    })
                    ->sortable(),

                IconColumn::make('is_default')
                    ->label('Padrão')
                    ->boolean(),
            ])
            ->filters([
                //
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
