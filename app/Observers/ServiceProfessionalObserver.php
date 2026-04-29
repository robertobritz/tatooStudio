<?php

namespace App\Observers;

use App\Models\ServiceProfessional;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class ServiceProfessionalObserver
{
    /**
     * Recalcula o subtotal e dispara o recálculo do serviço pai.
     * subtotal = hours * professional.hourly_cost
     */
    public function saving(ServiceProfessional $serviceProfessional): void
    {
        $hourlyCost = $serviceProfessional->professional?->hourly_cost ?? '0';
        $serviceProfessional->subtotal = (string) BigDecimal::of((string) $serviceProfessional->hours)
            ->multipliedBy(BigDecimal::of((string) $hourlyCost))
            ->toScale(4, RoundingMode::HALF_UP);
    }

    public function saved(ServiceProfessional $serviceProfessional): void
    {
        $serviceProfessional->service?->touch();
    }

    public function deleted(ServiceProfessional $serviceProfessional): void
    {
        $serviceProfessional->service?->touch();
    }
}
