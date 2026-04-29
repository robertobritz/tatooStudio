<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class VariableTax extends Model
{
    protected $fillable = [
        'name',
        'percentage',
        'is_active',
    ];

    protected function casts(): array
    {
        return [
            'percentage' => 'decimal:2',
            'is_active' => 'boolean',
        ];
    }
}
