<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class FixedExpense extends Model
{
    protected $fillable = [
        'name',
        'monthly_value',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'monthly_value' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
