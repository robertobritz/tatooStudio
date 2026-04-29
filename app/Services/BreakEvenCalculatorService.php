<?php

namespace App\Services;

use App\Models\FixedExpense;
use App\Models\PriceScenario;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class BreakEvenCalculatorService
{
    /**
     * Calcula o ponto de equilíbrio a partir de um PriceScenario já calculado.
     *
     * Fórmula:
     *   custo_variavel_unit = custo_direto + taxas_variaveis_absolutas
     *   margem_contribuicao = sale_price - custo_variavel_unit
     *   break_even_qty      = total_fixo / margem_contribuicao
     *
     * @return array{
     *     sale_price: string,
     *     direct_cost: string,
     *     variable_taxes_value: string,
     *     variable_cost_per_unit: string,
     *     contribution_margin: string,
     *     total_fixed: string,
     *     break_even_qty: string,
     *     is_viable: bool
     * }
     */
    public function calculate(PriceScenario $scenario): array
    {
        $round = RoundingMode::HALF_UP;

        $salePrice = BigDecimal::of((string) $scenario->sale_price);
        $directCost = BigDecimal::of((string) $scenario->direct_material_cost)
            ->plus(BigDecimal::of((string) $scenario->direct_labor_cost));
        $variableTaxesValue = BigDecimal::of((string) $scenario->variable_taxes_value);

        $totalFixed = BigDecimal::of((string) FixedExpense::where('is_active', true)->sum('monthly_value'));

        $variableCostPerUnit = $directCost->plus($variableTaxesValue);
        $contributionMargin = $salePrice->minus($variableCostPerUnit);

        $isViable = $contributionMargin->isGreaterThan(BigDecimal::zero());

        $breakEvenQty = BigDecimal::zero();
        if ($isViable) {
            $breakEvenQty = $totalFixed->dividedBy($contributionMargin, 2, $round);
        }

        return [
            'sale_price' => (string) $salePrice->toScale(2, $round),
            'direct_cost' => (string) $directCost->toScale(2, $round),
            'variable_taxes_value' => (string) $variableTaxesValue->toScale(2, $round),
            'variable_cost_per_unit' => (string) $variableCostPerUnit->toScale(2, $round),
            'contribution_margin' => (string) $contributionMargin->toScale(2, $round),
            'total_fixed' => (string) $totalFixed->toScale(2, $round),
            'break_even_qty' => (string) $breakEvenQty->toScale(2, $round),
            'is_viable' => $isViable,
        ];
    }
}
