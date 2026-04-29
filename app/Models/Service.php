<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Service extends Model
{
    protected $fillable = [
        'name',
        'description',
        'margin_scenario_1_id',
        'margin_scenario_2_id',
        'margin_scenario_3_id',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
        ];
    }

    public function marginScenario1(): BelongsTo
    {
        return $this->belongsTo(ProfitMargin::class, 'margin_scenario_1_id');
    }

    public function marginScenario2(): BelongsTo
    {
        return $this->belongsTo(ProfitMargin::class, 'margin_scenario_2_id');
    }

    public function marginScenario3(): BelongsTo
    {
        return $this->belongsTo(ProfitMargin::class, 'margin_scenario_3_id');
    }

    public function serviceMaterials(): HasMany
    {
        return $this->hasMany(ServiceMaterial::class);
    }

    public function serviceProfessionals(): HasMany
    {
        return $this->hasMany(ServiceProfessional::class);
    }

    public function priceScenarios(): HasMany
    {
        return $this->hasMany(PriceScenario::class);
    }
}
