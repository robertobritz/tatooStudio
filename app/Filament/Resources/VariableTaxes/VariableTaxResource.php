<?php

namespace App\Filament\Resources\VariableTaxes;

use App\Filament\Resources\VariableTaxes\Pages\CreateVariableTax;
use App\Filament\Resources\VariableTaxes\Pages\EditVariableTax;
use App\Filament\Resources\VariableTaxes\Pages\ListVariableTaxes;
use App\Filament\Resources\VariableTaxes\Schemas\VariableTaxForm;
use App\Filament\Resources\VariableTaxes\Tables\VariableTaxesTable;
use App\Models\VariableTax;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class VariableTaxResource extends Resource
{
    protected static ?string $model = VariableTax::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedReceiptPercent;

    protected static string|\UnitEnum|null $navigationGroup = 'Financeiro';

    protected static ?string $modelLabel = 'Taxa Variável';

    protected static ?string $pluralModelLabel = 'Taxas Variáveis';

    public static function form(Schema $schema): Schema
    {
        return VariableTaxForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return VariableTaxesTable::configure($table);
    }

    public static function getRelations(): array
    {
        return [
            //
        ];
    }

    public static function getPages(): array
    {
        return [
            'index' => ListVariableTaxes::route('/'),
            'create' => CreateVariableTax::route('/create'),
            'edit' => EditVariableTax::route('/{record}/edit'),
        ];
    }
}
