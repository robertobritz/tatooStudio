<?php

namespace Database\Seeders;

use App\Models\VariableTax;
use Illuminate\Database\Seeder;

class VariableTaxSeeder extends Seeder
{
    public function run(): void
    {
        VariableTax::firstOrCreate(
            ['name' => 'Simples Nacional'],
            [
                'name' => 'Simples Nacional',
                'percentage' => 15.00,
                'is_active' => false,
            ]
        );
    }
}
