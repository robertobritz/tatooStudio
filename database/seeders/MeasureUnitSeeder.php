<?php

namespace Database\Seeders;

use App\Models\MeasureUnit;
use Illuminate\Database\Seeder;

class MeasureUnitSeeder extends Seeder
{
    public function run(): void
    {
        $units = [
            ['name' => 'Mililitro', 'abbreviation' => 'mL'],
            ['name' => 'Grama', 'abbreviation' => 'g'],
            ['name' => 'Miligrama', 'abbreviation' => 'mg'],
            ['name' => 'Unidade', 'abbreviation' => 'un'],
            ['name' => 'Metro', 'abbreviation' => 'm'],
            ['name' => 'Centímetro', 'abbreviation' => 'cm'],
            ['name' => 'Par', 'abbreviation' => 'par'],
        ];

        foreach ($units as $unit) {
            MeasureUnit::firstOrCreate(['abbreviation' => $unit['abbreviation']], $unit);
        }
    }
}
