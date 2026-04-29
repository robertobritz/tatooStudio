<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class CompanyConfig extends Model
{
    protected $fillable = [
        'studio_name',
        'estimated_monthly_revenue',
    ];

    protected function casts(): array
    {
        return [
            'estimated_monthly_revenue' => 'decimal:2',
        ];
    }

    /** Retorna o registro singleton, criando se não existir. */
    public static function singleton(): static
    {
        return static::firstOrCreate(['id' => 1], [
            'studio_name' => '',
            'estimated_monthly_revenue' => 0,
        ]);
    }
}
