<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class MeasureUnit extends Model
{
    protected $fillable = [
        'name',
        'abbreviation',
    ];

    public function materials(): HasMany
    {
        return $this->hasMany(Material::class);
    }
}
