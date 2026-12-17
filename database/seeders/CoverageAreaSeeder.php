<?php

namespace Database\Seeders;

use App\Models\CoverageArea;
use Illuminate\Database\Seeder;

class CoverageAreaSeeder extends Seeder
{
    public function run(): void
    {
        $areas = [
            ['region' => 'Dhaka', 'name' => 'Uttara'],
            ['region' => 'Dhaka', 'name' => 'Mirpur'],
            ['region' => 'Dhaka', 'name' => 'Dhanmondi'],
            ['region' => 'Dhaka', 'name' => 'Bashundhara R/A'],
            ['region' => 'Gazipur', 'name' => 'Tongi'],
            ['region' => 'Narayanganj', 'name' => 'Chashara'],
        ];

        foreach ($areas as $index => $area) {
            CoverageArea::firstOrCreate(
                ['region' => $area['region'], 'name' => $area['name']],
                ['seed' => true, 'sort_order' => $index + 1]
            );
        }
    }
}
