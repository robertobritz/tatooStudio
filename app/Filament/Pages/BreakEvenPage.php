<?php

namespace App\Filament\Pages;

use App\Models\PriceScenario;
use App\Services\BreakEvenCalculatorService;
use Filament\Forms\Components\Select;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class BreakEvenPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.break-even-page';

    protected static string|\UnitEnum|null $navigationGroup = 'Precificação';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedScale;

    protected static ?string $navigationLabel = 'Ponto de Equilíbrio';

    protected static ?string $title = 'Ponto de Equilíbrio';

    protected static ?int $navigationSort = 3;

    public ?array $data = [];

    /** @var array<string, mixed>|null */
    public ?array $result = null;

    public ?string $errorMessage = null;

    public function mount(): void
    {
        $this->form->fill();
    }

    public function form(Schema $schema): Schema
    {
        return $schema
            ->components([
                Select::make('price_scenario_id')
                    ->label('Serviço + Cenário de Margem')
                    ->options(
                        PriceScenario::with(['service', 'profitMargin'])
                            ->get()
                            ->mapWithKeys(fn (PriceScenario $s) => [
                                $s->id => "{$s->service?->name} — {$s->profitMargin?->name}",
                            ])
                    )
                    ->required()
                    ->searchable(),
            ])
            ->statePath('data');
    }

    public function calculate(): void
    {
        $this->validate();

        $scenario = PriceScenario::with(['service', 'service.serviceMaterials', 'service.serviceProfessionals', 'profitMargin'])
            ->find($this->data['price_scenario_id']);

        if (! $scenario) {
            $this->errorMessage = 'Cenário não encontrado.';

            return;
        }

        $calculator = app(BreakEvenCalculatorService::class);

        try {
            $breakEven = $calculator->calculate($scenario->service, $scenario->profitMargin);
            $this->result = [
                'service_name' => $scenario->service?->name,
                'margin_name' => $scenario->profitMargin?->name,
                'sale_price' => number_format((float) $breakEven['sale_price'], 2, ',', '.'),
                'variable_cost_per_unit' => number_format((float) $breakEven['variable_cost_per_unit'], 2, ',', '.'),
                'contribution_margin' => number_format((float) $breakEven['contribution_margin'], 2, ',', '.'),
                'total_fixed' => number_format((float) $breakEven['total_fixed'], 2, ',', '.'),
                'break_even_units' => number_format((float) $breakEven['break_even_units'], 2, ',', '.'),
                'is_viable' => (float) $breakEven['break_even_units'] > 0 && (float) $breakEven['break_even_units'] < 10000,
            ];
            $this->errorMessage = null;
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->result = null;
        }
    }
}
