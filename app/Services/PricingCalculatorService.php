<?php

namespace App\Services;

use App\Models\CompanyConfig;
use App\Models\FixedExpense;
use App\Models\ProfitMargin;
use App\Models\Service;
use App\Models\VariableTax;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;
use Illuminate\Support\Carbon;
use InvalidArgumentException;

class PricingCalculatorService
{
    /**
     * Calcula o preço de venda de um serviço para um dado cenário de margem de lucro.
     *
     * Fórmula (margem calculada SOBRE o preço de venda, não sobre o custo):
     *
     *   custo_direto   = total_materiais + total_mao_de_obra
     *   pct_fixo       = soma_despesas_fixas_ativas / faturamento_estimado
     *   pct_variaveis  = soma(taxas_variaveis_ativas) / 100
     *   pct_margem     = margem_selecionada / 100
     *   divisor        = 1 - pct_fixo - pct_variaveis - pct_margem
     *   sale_price     = custo_direto / divisor
     *
     * Todos os cálculos usam Brick\Math\BigDecimal para evitar erros de ponto flutuante.
     *
     * @param  Service  $service  Serviço a ser precificado (com relations carregadas)
     * @param  ProfitMargin  $margin  Cenário de margem de lucro selecionado
     * @param  int  $scenarioNumber  Número do cenário (1, 2 ou 3)
     * @return array{
     *     service_id: int,
     *     profit_margin_id: int,
     *     scenario_number: int,
     *     direct_material_cost: string,
     *     direct_labor_cost: string,
     *     fixed_expense_pct: string,
     *     fixed_expense_value: string,
     *     variable_taxes_pct: string,
     *     variable_taxes_value: string,
     *     profit_margin_pct: string,
     *     profit_margin_value: string,
     *     sale_price: string,
     *     calculated_at: Carbon
     * }
     *
     * @throws InvalidArgumentException quando o divisor for <= 0
     */
    public function calculate(Service $service, ProfitMargin $margin, int $scenarioNumber = 1): array
    {
        $scale = 10;
        $round = RoundingMode::HALF_UP;

        // 1. Custo direto de materiais
        $directMaterialCost = BigDecimal::zero();
        foreach ($service->serviceMaterials as $item) {
            $directMaterialCost = $directMaterialCost->plus(BigDecimal::of((string) $item->subtotal));
        }

        // 2. Custo direto de mão de obra
        $directLaborCost = BigDecimal::zero();
        foreach ($service->serviceProfessionals as $item) {
            $directLaborCost = $directLaborCost->plus(BigDecimal::of((string) $item->subtotal));
        }

        $directCost = $directMaterialCost->plus($directLaborCost);

        // 3. Despesas fixas ativas e faturamento estimado
        $totalFixed = BigDecimal::of((string) FixedExpense::where('is_active', true)->sum('monthly_value'));
        $config = CompanyConfig::singleton();
        $estimatedRevenue = BigDecimal::of((string) $config->estimated_monthly_revenue);

        $fixedExpensePct = BigDecimal::zero();
        if ($estimatedRevenue->isGreaterThan(BigDecimal::zero())) {
            $fixedExpensePct = $totalFixed->dividedBy($estimatedRevenue, $scale, $round);
        }

        // 4. Taxas variáveis ativas (percentual total)
        $totalVariablePct = BigDecimal::of((string) VariableTax::where('is_active', true)->sum('percentage'));
        $variableTaxesPct = $totalVariablePct->dividedBy(BigDecimal::of('100'), $scale, $round);

        // 5. Margem de lucro
        $profitMarginPct = BigDecimal::of((string) $margin->percentage)
            ->dividedBy(BigDecimal::of('100'), $scale, $round);

        // 6. Divisor: 1 - pct_fixo - pct_variaveis - pct_margem
        $divisor = BigDecimal::of('1')
            ->minus($fixedExpensePct)
            ->minus($variableTaxesPct)
            ->minus($profitMarginPct);

        if ($divisor->isLessThanOrEqualTo(BigDecimal::zero())) {
            throw new InvalidArgumentException(
                "O divisor calculado ({$divisor}) é menor ou igual a zero. "
                .'A soma das margens, despesas fixas e taxas variáveis excede 100% do preço de venda. '
                .'Reduza as margens ou os percentuais de custo.'
            );
        }

        // 7. Preço de venda final
        $salePrice = $directCost->dividedBy($divisor, $scale, $round);

        // 8. Valores absolutos de cada componente
        $fixedExpenseValue = $salePrice->multipliedBy($fixedExpensePct);
        $variableTaxesValue = $salePrice->multipliedBy($variableTaxesPct);
        $profitMarginValue = $salePrice->multipliedBy($profitMarginPct);

        return [
            'service_id' => $service->id,
            'profit_margin_id' => $margin->id,
            'scenario_number' => $scenarioNumber,
            'direct_material_cost' => (string) $directMaterialCost->toScale(2, $round),
            'direct_labor_cost' => (string) $directLaborCost->toScale(2, $round),
            'fixed_expense_pct' => (string) $fixedExpensePct->toScale(4, $round),
            'fixed_expense_value' => (string) $fixedExpenseValue->toScale(2, $round),
            'variable_taxes_pct' => (string) $variableTaxesPct->toScale(4, $round),
            'variable_taxes_value' => (string) $variableTaxesValue->toScale(2, $round),
            'profit_margin_pct' => (string) $profitMarginPct->toScale(2, $round),
            'profit_margin_value' => (string) $profitMarginValue->toScale(2, $round),
            'sale_price' => (string) $salePrice->toScale(2, $round),
            'calculated_at' => now(),
        ];
    }
}
