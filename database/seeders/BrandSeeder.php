<?php

namespace Database\Seeders;

use App\Models\Brand;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    /**
     * Only the NAMES are seeded. relationship_type is left empty on purpose so no brand is
     * wrongly labelled as a client. Brands stay inactive (hidden) until the relationship
     * and details are set in the admin panel.
     */
    public function run(): void
    {
        $brands = [
            'PatnaKart',
            'PatnaSMS',
            'News Next Bihar',
            'Bihar Corporate Cricket League',
            'Intenext Cyber Warriors',
            'Cyber Secure Bihar',
            'Next Talks',
        ];

        foreach ($brands as $i => $name) {
            Brand::firstOrCreate(
                ['slug' => Str::slug($name)],
                [
                    'name' => $name,
                    'relationship_type' => null,
                    'sort_order' => $i + 1,
                    'is_active' => false,
                    'is_featured' => false,
                ]
            );
        }
    }
}
