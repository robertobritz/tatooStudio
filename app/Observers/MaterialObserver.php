<?php

namespace App\Observers;

use App\Models\Material;
use Brick\Math\BigDecimal;
use Brick\Math\RoundingMode;

class MaterialObserver
{
    /**
     * Recalcula o custo unitário sempre que o material for salvo.
     * unit_cost = reference_price / reference_quantity
     */
    public function saving(Material $material): void
    {
        if ((float) $material->reference_quantity > 0) {
            $material->unit_cost = (string) BigDecimal::of((string) $material->reference_price)
                ->dividedBy(BigDecimal::of((string) $material->reference_quantity), 6, RoundingMode::HALF_UP);
        }
    }
}
