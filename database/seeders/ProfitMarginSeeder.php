<?php

namespace Database\Seeders;

use App\Models\ProfitMargin;
use Illuminate\Database\Seeder;

class ProfitMarginSeeder extends Seeder
{
    public function run(): void
    {
        $margins = [
            ['name' => 'Conservador 10%', 'percentage' => 10.00, 'is_default' => false],
            ['name' => 'Moderado 20%', 'percentage' => 20.00, 'is_default' => false],
            ['name' => 'Padrão 30%', 'percentage' => 30.00, 'is_default' => true],
            ['name' => 'Agressivo 40%', 'percentage' => 40.00, 'is_default' => false],
            ['name' => 'Premium 50%', 'percentage' => 50.00, 'is_default' => false],
        ];

        foreach ($margins as $margin) {
            ProfitMargin::firstOrCreate(['name' => $margin['name']], $margin);
        }
    }
}
