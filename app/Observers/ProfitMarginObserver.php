<?php

namespace App\Observers;

use App\Models\ProfitMargin;

class ProfitMarginObserver
{
    /**
     * Garante que apenas uma margem de lucro seja marcada como padrão.
     * Ao salvar com is_default=true, desmarca todas as outras.
     */
    public function saved(ProfitMargin $profitMargin): void
    {
        if ($profitMargin->is_default) {
            ProfitMargin::where('id', '!=', $profitMargin->id)
                ->where('is_default', true)
                ->update(['is_default' => false]);
        }
    }
}
