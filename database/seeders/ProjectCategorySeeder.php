<?php

namespace Database\Seeders;

use App\Models\ProjectCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ProjectCategorySeeder extends Seeder
{
    public function run(): void
    {
        $categories = [
            'Software & Applications',
            'Websites & E-commerce',
            'Digital Marketing',
            'Branding & Creative',
            'Communication & Automation',
            'E-Governance',
        ];

        foreach ($categories as $i => $name) {
            ProjectCategory::updateOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }
    }
}
