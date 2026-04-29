<?php

namespace App\Filament\Pages;

use App\Actions\SimulateLimitPriceAction;
use App\Models\ProfitMargin;
use App\Models\Service;
use Filament\Forms\Components\Select;
use Filament\Forms\Components\TextInput;
use Filament\Forms\Concerns\InteractsWithForms;
use Filament\Forms\Contracts\HasForms;
use Filament\Pages\Page;
use Filament\Schemas\Schema;
use Filament\Support\Icons\Heroicon;

class LimitPriceSimulatorPage extends Page implements HasForms
{
    use InteractsWithForms;

    protected string $view = 'filament.pages.limit-price-simulator-page';

    protected static string|\UnitEnum|null $navigationGroup = 'Precificação';

    protected static string|\BackedEnum|null $navigationIcon = Heroicon::OutlinedCalculator;

    protected static ?string $navigationLabel = 'Simulador de Preço-Limite';

    protected static ?string $title = 'Simulador de Preço-Limite';

    protected static ?int $navigationSort = 4;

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
                Select::make('service_id')
                    ->label('Serviço')
                    ->options(Service::where('is_active', true)->pluck('name', 'id'))
                    ->required()
                    ->searchable(),

                Select::make('profit_margin_id')
                    ->label('Margem de Referência')
                    ->options(ProfitMargin::pluck('name', 'id'))
                    ->required()
                    ->searchable(),

                TextInput::make('limit_price')
                    ->label('Preço-Limite Desejado (R$)')
                    ->numeric()
                    ->minValue(0.01)
                    ->required()
                    ->prefix('R$'),
            ])
            ->statePath('data');
    }

    public function simulate(): void
    {
        $this->validate();

        $service = Service::with(['serviceMaterials', 'serviceProfessionals'])->find($this->data['service_id']);
        $margin = ProfitMargin::find($this->data['profit_margin_id']);

        if (! $service || ! $margin) {
            $this->errorMessage = 'Serviço ou margem não encontrados.';

            return;
        }

        try {
            $action = app(SimulateLimitPriceAction::class);
            $raw = $action->execute($service, (string) $this->data['limit_price'], (string) $margin->percentage);

            $this->result = [
                'limit_price' => number_format((float) $raw['limit_price'], 2, ',', '.'),
                'direct_cost' => number_format((float) $raw['direct_cost'], 2, ',', '.'),
                'required_margin_pct' => number_format((float) $raw['required_margin_pct'], 2, ',', '.'),
                'savings_in_fixed_expenses' => number_format((float) $raw['savings_in_fixed_expenses'], 2, ',', '.'),
                'reduction_in_variable_taxes_pct' => number_format((float) $raw['reduction_in_variable_taxes_pct'], 2, ',', '.'),
                'is_achievable' => $raw['is_achievable'],
            ];
            $this->errorMessage = null;
        } catch (\Exception $e) {
            $this->errorMessage = $e->getMessage();
            $this->result = null;
        }
    }
}
