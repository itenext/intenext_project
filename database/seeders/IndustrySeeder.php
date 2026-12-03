<?php

namespace Database\Seeders;

use App\Models\Industry;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class IndustrySeeder extends Seeder
{
    public function run(): void
    {
        $industries = [
            ['Education', 'graduation-cap'],
            ['Healthcare', 'heart-pulse'],
            ['Agriculture', 'sprout'],
            ['Retail', 'store'],
            ['E-commerce', 'shopping-cart'],
            ['Government', 'landmark'],
            ['Real Estate', 'building-2'],
            ['Hospitality', 'hotel'],
            ['Manufacturing', 'factory'],
            ['Startups', 'rocket'],
            ['NGOs', 'hand-heart'],
            ['Associations', 'users'],
        ];

        foreach ($industries as $i => [$name, $icon]) {
            Industry::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
