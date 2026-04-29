<?php

namespace Database\Seeders;

use App\Models\CompanyConfig;
use Illuminate\Database\Seeder;

class CompanyConfigSeeder extends Seeder
{
    public function run(): void
    {
        CompanyConfig::firstOrCreate(
            ['id' => 1],
            [
                'studio_name' => '',
                'estimated_monthly_revenue' => 0,
            ]
        );
    }
}
