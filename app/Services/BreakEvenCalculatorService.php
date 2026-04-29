<?php

namespace App\Services;

use App\Models\FixedExpense;
use App\Models\ProfitMargin;
use App\Models\Service;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class BreakEvenCalculatorService
{
    /**
     * Calcula o ponto de equilíbrio: quantas unidades do serviço precisam ser
     * vendidas no mês para cobrir todas as despesas fixas ativas.
     *
     * Fórmula:
     *   margem_contribuicao = sale_price - custo_variavel_por_unidade
     *   break_even_qty      = total_fixo / margem_contribuicao
     *
     * Custo variável por unidade = custo_direto + taxas_variaveis_absolutas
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
    public function calculate(
        Service $service,
        ProfitMargin $margin,
        string $salePrice,
        string $directCost,
        string $variableTaxesValue
    ): array {
        $round = RoundingMode::HALF_UP;

        $salePriceDec = BigDecimal::of($salePrice);
        $directCostDec = BigDecimal::of($directCost);
        $variableTaxesDec = BigDecimal::of($variableTaxesValue);

        $totalFixed = BigDecimal::of((string) FixedExpense::where('is_active', true)->sum('monthly_value'));

        $variableCostPerUnit = $directCostDec->plus($variableTaxesDec);
        $contributionMargin = $salePriceDec->minus($variableCostPerUnit);

        $isViable = $contributionMargin->isGreaterThan(BigDecimal::zero());

        $breakEvenQty = BigDecimal::zero();
        if ($isViable) {
            $breakEvenQty = $totalFixed->dividedBy($contributionMargin, 2, $round);
        }

        return [
            'sale_price' => (string) $salePriceDec->toScale(2, $round),
            'direct_cost' => (string) $directCostDec->toScale(2, $round),
            'variable_taxes_value' => (string) $variableTaxesDec->toScale(2, $round),
            'variable_cost_per_unit' => (string) $variableCostPerUnit->toScale(2, $round),
            'contribution_margin' => (string) $contributionMargin->toScale(2, $round),
            'total_fixed' => (string) $totalFixed->toScale(2, $round),
            'break_even_qty' => (string) $breakEvenQty->toScale(2, $round),
            'is_viable' => $isViable,
        ];
    }
}
