<?php

namespace App\Observers;

use App\Models\PriceScenario;
use App\Models\ProfitMargin;
use App\Models\Service;
use App\Services\PricingCalculatorService;
use Illuminate\Support\Facades\Log;
use InvalidArgumentException;

class ServiceObserver
{
    public function __construct(private PricingCalculatorService $calculator) {}

    /**
     * Dispara o recálculo dos cenários de preço ao salvar o serviço.
     * Persiste até 3 PriceScenarios conforme as margens configuradas.
     */
    public function saved(Service $service): void
    {
        $service->loadMissing(['serviceMaterials.material', 'serviceProfessionals.professional']);

        $scenarios = [
            1 => $service->margin_scenario_1_id,
            2 => $service->margin_scenario_2_id,
            3 => $service->margin_scenario_3_id,
        ];

        foreach ($scenarios as $number => $marginId) {
            if (! $marginId) {
                PriceScenario::where('service_id', $service->id)
                    ->where('scenario_number', $number)
                    ->delete();

                continue;
            }

            $margin = ProfitMargin::find($marginId);
            if (! $margin) {
                continue;
            }

            try {
                $data = $this->calculator->calculate($service, $margin, $number);
                PriceScenario::updateOrCreate(
                    [
                        'service_id' => $service->id,
                        'scenario_number' => $number,
                    ],
                    $data
                );
            } catch (InvalidArgumentException $e) {
                Log::warning("PricingCalculator: serviço {$service->id}, cenário {$number}: {$e->getMessage()}");
            }
        }
    }
}
