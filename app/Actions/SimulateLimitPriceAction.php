<?php

namespace App\Actions;

use App\Models\CompanyConfig;
use App\Models\FixedExpense;
use App\Models\Service;
use App\Models\VariableTax;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class SimulateLimitPriceAction
{
    /**
     * Dado um preço-limite desejado pelo usuário, calcula o que precisaria
     * mudar para atingi-lo, mantendo os demais fatores constantes.
     *
     * @param  string  $limitPrice  Preço-limite desejado
     * @param  string  $currentMarginPct  Margem atual (ex: "30.00")
     * @return array{
     *     limit_price: string,
     *     direct_cost: string,
     *     required_margin_pct: string,
     *     savings_in_fixed_expenses: string,
     *     reduction_in_variable_taxes_pct: string,
     *     is_achievable: bool
     * }
     */
    public function execute(Service $service, string $limitPrice, string $currentMarginPct): array
    {
        $scale = 10;
        $round = RoundingMode::HALF_UP;
        $service->load(['serviceMaterials', 'serviceProfessionals']);

        $directMaterial = $service->serviceMaterials->sum(fn ($m) => (float) $m->subtotal);
        $directLabor = $service->serviceProfessionals->sum(fn ($p) => (float) $p->subtotal);
        $directCost = BigDecimal::of(number_format($directMaterial + $directLabor, 10, '.', ''));

        $config = CompanyConfig::singleton();
        $estimatedRevenue = BigDecimal::of((string) $config->estimated_monthly_revenue);

        $totalFixed = BigDecimal::of((string) FixedExpense::where('is_active', true)->sum('monthly_value'));

        $fixedExpensePct = BigDecimal::zero();
        if ($estimatedRevenue->isGreaterThan(BigDecimal::zero())) {
            $fixedExpensePct = $totalFixed->dividedBy($estimatedRevenue, $scale, $round);
        }

        $totalVariablePct = BigDecimal::of((string) VariableTax::where('is_active', true)->sum('percentage'));
        $variableTaxesPct = $totalVariablePct->dividedBy(BigDecimal::of('100'), $scale, $round);

        $limitPriceDec = BigDecimal::of($limitPrice);

        if ($limitPriceDec->isLessThanOrEqualTo($directCost)) {
            return [
                'limit_price' => (string) $limitPriceDec->toScale(2, $round),
                'direct_cost' => (string) $directCost->toScale(2, $round),
                'required_margin_pct' => '0.00',
                'savings_in_fixed_expenses' => '0.00',
                'reduction_in_variable_taxes_pct' => '0.00',
                'is_achievable' => false,
            ];
        }

        // Nova margem resultante: margem = 1 - pct_fixo - pct_variaveis - (custo_direto / preco_limite)
        $costRatio = $directCost->dividedBy($limitPriceDec, $scale, $round);
        $requiredMargin = BigDecimal::of('1')
            ->minus($fixedExpensePct)
            ->minus($variableTaxesPct)
            ->minus($costRatio);
        $requiredMarginPct = $requiredMargin->multipliedBy(BigDecimal::of('100'))->toScale(2, $round);

        // Economia necessária em despesas fixas (mantendo margem atual)
        $marginPct = BigDecimal::of($currentMarginPct)->dividedBy(BigDecimal::of('100'), $scale, $round);
        $allowedFixedPct = BigDecimal::of('1')
            ->minus($variableTaxesPct)
            ->minus($marginPct)
            ->minus($costRatio);

        $savingsInFixed = BigDecimal::zero();
        if ($allowedFixedPct->isGreaterThan(BigDecimal::zero()) && $estimatedRevenue->isGreaterThan(BigDecimal::zero())) {
            $allowedFixedTotal = $allowedFixedPct->multipliedBy($estimatedRevenue);
            $savings = $totalFixed->minus($allowedFixedTotal);
            if ($savings->isGreaterThan(BigDecimal::zero())) {
                $savingsInFixed = $savings;
            }
        }

        // Redução necessária em taxas variáveis (mantendo margem atual)
        $allowedVariablePct = BigDecimal::of('1')
            ->minus($fixedExpensePct)
            ->minus($marginPct)
            ->minus($costRatio);

        $reductionInVariablePct = BigDecimal::zero();
        if ($variableTaxesPct->isGreaterThan($allowedVariablePct)) {
            $reductionInVariablePct = $variableTaxesPct->minus($allowedVariablePct)->multipliedBy(BigDecimal::of('100'));
        }

        return [
            'limit_price' => (string) $limitPriceDec->toScale(2, $round),
            'direct_cost' => (string) $directCost->toScale(2, $round),
            'required_margin_pct' => (string) $requiredMarginPct,
            'savings_in_fixed_expenses' => (string) $savingsInFixed->toScale(2, $round),
            'reduction_in_variable_taxes_pct' => (string) $reductionInVariablePct->toScale(2, $round),
            'is_achievable' => $requiredMarginPct->isGreaterThanOrEqualTo(BigDecimal::zero()),
        ];
    }
}
