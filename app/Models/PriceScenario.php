<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PriceScenario extends Model
{
    protected $fillable = [
        'service_id',
        'profit_margin_id',
        'scenario_number',
        'direct_material_cost',
        'direct_labor_cost',
        'fixed_expense_pct',
        'fixed_expense_value',
        'variable_taxes_pct',
        'variable_taxes_value',
        'profit_margin_pct',
        'profit_margin_value',
        'sale_price',
        'calculated_at',
    ];

    protected function casts(): array
    {
        return [
            'scenario_number' => 'integer',
            'direct_material_cost' => 'decimal:2',
            'direct_labor_cost' => 'decimal:2',
            'fixed_expense_pct' => 'decimal:4',
            'fixed_expense_value' => 'decimal:2',
            'variable_taxes_pct' => 'decimal:4',
            'variable_taxes_value' => 'decimal:2',
            'profit_margin_pct' => 'decimal:2',
            'profit_margin_value' => 'decimal:2',
            'sale_price' => 'decimal:2',
            'calculated_at' => 'datetime',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function profitMargin(): BelongsTo
    {
        return $this->belongsTo(ProfitMargin::class);
    }
}
