<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Material extends Model
{
    protected $fillable = [
        'name',
        'measure_unit_id',
        'reference_quantity',
        'reference_price',
        'unit_cost',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'reference_quantity' => 'decimal:4',
            'reference_price' => 'decimal:2',
            'unit_cost' => 'decimal:6',
            'is_active' => 'boolean',
        ];
    }

    public function measureUnit(): BelongsTo
    {
        return $this->belongsTo(MeasureUnit::class);
    }

    public function serviceMaterials(): HasMany
    {
        return $this->hasMany(ServiceMaterial::class);
    }
}
