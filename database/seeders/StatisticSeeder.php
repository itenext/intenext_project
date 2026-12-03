<?php

namespace Database\Seeders;

use App\Models\Statistic;
use Illuminate\Database\Seeder;

class StatisticSeeder extends Seeder
{
    /**
     * Only "Years of Experience" is real (calculated from 2013). The other counters have
     * no value yet, so they stay hidden until verified numbers are entered in the admin panel.
     */
    public function run(): void
    {
        $stats = [
            ['years', 'Years of Experience', '+', true],
            ['projects', 'Projects Delivered', '+', false],
            ['clients', 'Clients Served', '+', false],
            ['initiatives', 'Digital Initiatives', '+', false],
        ];

        foreach ($stats as $i => [$key, $label, $suffix, $active]) {
            Statistic::firstOrCreate(
                ['key' => $key],
                ['label' => $label, 'suffix' => $suffix, 'value' => null, 'sort_order' => $i + 1, 'is_active' => $active]
            );
        }
    }
}
