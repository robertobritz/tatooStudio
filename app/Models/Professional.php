<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Professional extends Model
{
    protected $fillable = [
        'name',
        'monthly_cost',
        'monthly_billable_hours',
        'hourly_cost',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_cost' => 'decimal:2',
            'monthly_billable_hours' => 'decimal:2',
            'hourly_cost' => 'decimal:4',
            'is_active' => 'boolean',
        ];
    }

    public function serviceProfessionals(): HasMany
    {
        return $this->hasMany(ServiceProfessional::class);
    }
}
