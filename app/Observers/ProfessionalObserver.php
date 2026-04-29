<?php

namespace App\Observers;

use App\Models\Professional;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class ProfessionalObserver
{
    /**
     * Recalcula o custo/hora sempre que o profissional for salvo.
     * hourly_cost = monthly_cost / monthly_billable_hours
     */
    public function saving(Professional $professional): void
    {
        if ((float) $professional->monthly_billable_hours > 0) {
            $professional->hourly_cost = (string) BigDecimal::of((string) $professional->monthly_cost)
                ->dividedBy(BigDecimal::of((string) $professional->monthly_billable_hours), 4, RoundingMode::HALF_UP);
        }
    }
}
