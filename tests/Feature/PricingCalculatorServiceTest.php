<?php

use App\Models\CompanyConfig;
use App\Models\FixedExpense;
use App\Models\Material;
use App\Models\MeasureUnit;
use App\Models\Professional;
use App\Models\ProfitMargin;
use App\Models\Service;
use App\Models\ServiceMaterial;
use App\Models\ServiceProfessional;
use App\Models\VariableTax;
use App\Services\PricingCalculatorService;
use Illuminate\Foundation\Testing\RefreshDatabase;

uses(RefreshDatabase::class);

beforeEach(function () {
    $this->calculator = new PricingCalculatorService;
});

it('calcula o preço de venda corretamente com o exemplo da transcrição', function () {
    CompanyConfig::create(['id' => 1, 'estimated_monthly_revenue' => 10000.00]);
    FixedExpense::create(['name' => 'Aluguel', 'monthly_value' => 880.00, 'is_active' => true]);
    VariableTax::create(['name' => 'Imposto', 'percentage' => 15.00, 'is_active' => true]);

    $margin = ProfitMargin::create(['name' => 'Padrão', 'percentage' => 30.00, 'is_default' => false]);
    $service = Service::create(['name' => 'Tatuagem P&B', 'margin_scenario_1_id' => $margin->id]);

    $unit = MeasureUnit::create(['name' => 'Mililitro', 'abbreviation' => 'mL']);
    $mat = Material::create([
        'name' => 'Tinta', 'measure_unit_id' => $unit->id,
        'reference_quantity' => 1, 'reference_price' => 200.50, 'unit_cost' => 200.50,
    ]);
    ServiceMaterial::create(['service_id' => $service->id, 'material_id' => $mat->id, 'quantity' => 1, 'subtotal' => 200.50]);

    $prof = Professional::create(['name' => 'Tatuador', 'monthly_cost' => 5000, 'monthly_billable_hours' => 100, 'hourly_cost' => 50.0]);
    ServiceProfessional::create(['service_id' => $service->id, 'professional_id' => $prof->id, 'hours' => 1.7, 'subtotal' => 85.00]);

    $service->load(['serviceMaterials', 'serviceProfessionals']);
    $result = $this->calculator->calculate($service, $margin, 1);

    // Divisor: 1 - 0.088 - 0.15 - 0.30 = 0.462 → Preço: 285.50 / 0.462 ≈ 617.97
    expect($result['sale_price'])->toBe('617.97');
    expect($result['direct_material_cost'])->toBe('200.50');
    expect($result['direct_labor_cost'])->toBe('85.00');
    expect($result['scenario_number'])->toBe(1);
});

it('lança exceção quando o divisor é zero ou negativo', function () {
    CompanyConfig::create(['id' => 1, 'estimated_monthly_revenue' => 10000.00]);
    FixedExpense::create(['name' => 'Despesa', 'monthly_value' => 5000.00, 'is_active' => true]);
    VariableTax::create(['name' => 'Taxa', 'percentage' => 40.00, 'is_active' => true]);

    $margin = ProfitMargin::create(['name' => 'Alta', 'percentage' => 30.00, 'is_default' => false]);
    $service = Service::create(['name' => 'Serviço X', 'margin_scenario_1_id' => $margin->id]);
    $service->load(['serviceMaterials', 'serviceProfessionals']);

    expect(fn () => $this->calculator->calculate($service, $margin, 1))
        ->toThrow(InvalidArgumentException::class);
});

it('retorna custo direto zero quando o serviço não tem materiais nem profissionais', function () {
    CompanyConfig::create(['id' => 1, 'estimated_monthly_revenue' => 10000.00]);

    $margin = ProfitMargin::create(['name' => 'Padrão', 'percentage' => 30.00, 'is_default' => false]);
    $service = Service::create(['name' => 'Serviço Vazio', 'margin_scenario_1_id' => $margin->id]);
    $service->load(['serviceMaterials', 'serviceProfessionals']);

    $result = $this->calculator->calculate($service, $margin, 1);

    expect($result['direct_material_cost'])->toBe('0.00');
    expect($result['direct_labor_cost'])->toBe('0.00');
    expect($result['sale_price'])->toBe('0.00');
});

it('calcula corretamente quando não há despesas fixas cadastradas', function () {
    CompanyConfig::create(['id' => 1, 'estimated_monthly_revenue' => 10000.00]);

    $margin = ProfitMargin::create(['name' => 'Padrão', 'percentage' => 30.00, 'is_default' => false]);
    $service = Service::create(['name' => 'Serviço Y', 'margin_scenario_1_id' => $margin->id]);

    $unit = MeasureUnit::create(['name' => 'Unidade', 'abbreviation' => 'un']);
    $mat = Material::create(['name' => 'Produto', 'measure_unit_id' => $unit->id, 'reference_quantity' => 1, 'reference_price' => 100, 'unit_cost' => 100]);
    ServiceMaterial::create(['service_id' => $service->id, 'material_id' => $mat->id, 'quantity' => 1, 'subtotal' => 100.00]);

    $service->load(['serviceMaterials', 'serviceProfessionals']);
    $result = $this->calculator->calculate($service, $margin, 1);

    // Divisor: 1 - 0 - 0 - 0.30 = 0.70 → Preço: 100 / 0.70 ≈ 142.86
    expect($result['sale_price'])->toBe('142.86');
});
