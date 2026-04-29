<?php

namespace App\Filament\Resources\ProfitMargins;

use App\Filament\Resources\ProfitMargins\Pages\CreateProfitMargin;
use App\Filament\Resources\ProfitMargins\Pages\EditProfitMargin;
use App\Filament\Resources\ProfitMargins\Pages\ListProfitMargins;
use App\Filament\Resources\ProfitMargins\Schemas\ProfitMarginForm;
use App\Filament\Resources\ProfitMargins\Tables\ProfitMarginsTable;
use App\Models\ProfitMargin;
use BackedEnum;
use Filament\Resources\Resource;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;
use Filament\Tables\Table;

class ProfitMarginResource extends Resource
{
    protected static ?string $model = ProfitMargin::class;

    protected static string|BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static string|\UnitEnum|null $navigationGroup = 'Cadastros';

    protected static ?string $modelLabel = 'Margem de Lucro';

    protected static ?string $pluralModelLabel = 'Margens de Lucro';

    public static function form(Schema $schema): Schema
    {
        return ProfitMarginForm::configure($schema);
    }

    public static function table(Table $table): Table
    {
        return ProfitMarginsTable::configure($table);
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
            'index' => ListProfitMargins::route('/'),
            'create' => CreateProfitMargin::route('/create'),
            'edit' => EditProfitMargin::route('/{record}/edit'),
        ];
    }
}
