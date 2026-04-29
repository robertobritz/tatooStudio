<?php

namespace App\Observers;

use App\Models\ServiceMaterial;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class ServiceMaterialObserver
{
    /**
     * Recalcula o subtotal e dispara o recálculo do serviço pai.
     * subtotal = quantity * material.unit_cost
     */
    public function saving(ServiceMaterial $serviceMaterial): void
    {
        $unitCost = $serviceMaterial->material?->unit_cost ?? '0';
        $serviceMaterial->subtotal = (string) BigDecimal::of((string) $serviceMaterial->quantity)
            ->multipliedBy(BigDecimal::of((string) $unitCost))
            ->toScale(4, RoundingMode::HALF_UP);
    }

    public function saved(ServiceMaterial $serviceMaterial): void
    {
        $serviceMaterial->service?->touch();
    }

    public function deleted(ServiceMaterial $serviceMaterial): void
    {
        $serviceMaterial->service?->touch();
    }
}
