<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class ProfitMargin extends Model
{
    protected $fillable = [
        'name',
        'percentage',
        'is_default',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'is_default' => 'boolean',
        ];
    }

    public function services1(): HasMany
    {
        return $this->hasMany(Service::class, 'margin_scenario_1_id');
    }

    public function services2(): HasMany
    {
        return $this->hasMany(Service::class, 'margin_scenario_2_id');
    }

    public function services3(): HasMany
    {
        return $this->hasMany(Service::class, 'margin_scenario_3_id');
    }

    public function priceScenarios(): HasMany
    {
        return $this->hasMany(PriceScenario::class);
    }
}
