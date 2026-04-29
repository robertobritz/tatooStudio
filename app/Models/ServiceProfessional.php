<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ServiceProfessional extends Model
{
    protected $fillable = [
        'service_id',
        'professional_id',
        'hours',
        'subtotal',
    ];

    protected function casts(): array
    {
        return [
            'hours' => 'decimal:2',
            'subtotal' => 'decimal:4',
        ];
    }

    public function service(): BelongsTo
    {
        return $this->belongsTo(Service::class);
    }

    public function professional(): BelongsTo
    {
        return $this->belongsTo(Professional::class);
    }
}
