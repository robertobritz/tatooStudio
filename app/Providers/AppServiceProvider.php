<?php

namespace App\Providers;

use App\Models\Material;
use App\Models\Professional;
use App\Models\ProfitMargin;
use App\Models\Service;
use App\Models\ServiceMaterial;
use App\Models\ServiceProfessional;
use App\Observers\MaterialObserver;
use App\Observers\ProfessionalObserver;
use App\Observers\ProfitMarginObserver;
use App\Observers\ServiceMaterialObserver;
use App\Observers\ServiceObserver;
use App\Observers\ServiceProfessionalObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    /**
     * Register any application services.
     */
    public function register(): void
    {
        //
    }

    /**
     * Bootstrap any application services.
     */
    public function boot(): void
    {
        Material::observe(MaterialObserver::class);
        Professional::observe(ProfessionalObserver::class);
        ProfitMargin::observe(ProfitMarginObserver::class);
        Service::observe(ServiceObserver::class);
        ServiceMaterial::observe(ServiceMaterialObserver::class);
        ServiceProfessional::observe(ServiceProfessionalObserver::class);
    }
}
