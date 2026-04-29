<?php

namespace App\Filament\Pages;

use App\Models\PriceScenario;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class PriceAnalysisPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.price-analysis-page';

    protected static string|\UnitEnum|null $navigationGroup = 'Precificação';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedChartBar;

    protected static ?string $navigationLabel = 'Análise de Preço';

    protected static ?string $title = 'Análise de Preço';

    protected static ?int $navigationSort = 2;

    public ?array $data = [];

    /** @var array<int, array<string, mixed>> */
    public array $scenarios = [];

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('service_id')
                    ->label('Serviço')
                    ->options(Service::where('is_active', true)->pluck('name', 'id'))
                    ->required()
                    ->searchable()
                    ->live()
                    ->afterStateUpdated(fn () => $this->loadScenarios()),
            ])
            ->statePath('data');
    }

    public function loadScenarios(): void
    {
        $serviceId = $this->data['service_id'] ?? null;

        if (! $serviceId) {
            $this->scenarios = [];

            return;
        }

        $this->scenarios = PriceScenario::with(['profitMargin'])
            ->where('service_id', $serviceId)
            ->orderBy('scenario_number')
            ->get()
            ->map(fn (PriceScenario $s) => [
                'scenario_number' => $s->scenario_number,
                'margin_name' => $s->profitMargin?->name ?? '-',
                'direct_material_cost' => number_format((float) $s->direct_material_cost, 2, ',', '.'),
                'direct_labor_cost' => number_format((float) $s->direct_labor_cost, 2, ',', '.'),
                'fixed_expense_value' => number_format((float) $s->fixed_expense_value, 2, ',', '.'),
                'fixed_expense_pct' => number_format((float) $s->fixed_expense_pct * 100, 2, ',', '.'),
                'variable_taxes_value' => number_format((float) $s->variable_taxes_value, 2, ',', '.'),
                'variable_taxes_pct' => number_format((float) $s->variable_taxes_pct * 100, 2, ',', '.'),
                'profit_margin_value' => number_format((float) $s->profit_margin_value, 2, ',', '.'),
                'profit_margin_pct' => number_format((float) $s->profit_margin_pct, 2, ',', '.'),
                'sale_price' => number_format((float) $s->sale_price, 2, ',', '.'),
                'calculated_at' => $s->calculated_at?->format('d/m/Y H:i'),
            ])
            ->toArray();
    }
}
