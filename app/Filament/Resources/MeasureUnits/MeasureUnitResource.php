<?php

namespace App\Filament\Resources\MeasureUnits;

use App\Filament\Resources\MeasureUnits\Pages\CreateMeasureUnit;
use App\Filament\Resources\MeasureUnits\Pages\EditMeasureUnit;
use App\Filament\Resources\MeasureUnits\Pages\ListMeasureUnits;
use App\Filament\Resources\MeasureUnits\Schemas\MeasureUnitForm;
use App\Filament\Resources\MeasureUnits\Tables\MeasureUnitsTable;
use App\Models\MeasureUnit;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class MeasureUnitResource extends Resource
{
    protected static ?string $model = MeasureUnit::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedBeaker;

    protected static string|\UnitEnum|null $navigationGroup = 'Cadastros';

    protected static ?string $modelLabel = 'Unidade de Medida';

    protected static ?string $pluralModelLabel = 'Unidades de Medida';

    public static function form(Schema $schema): Schema
    {
        return MeasureUnitForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return MeasureUnitsTable::configure($table);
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
            'index' => ListMeasureUnits::route('/'),
            'create' => CreateMeasureUnit::route('/create'),
            'edit' => EditMeasureUnit::route('/{record}/edit'),
        ];
    }
}
