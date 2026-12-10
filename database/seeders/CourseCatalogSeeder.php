<?php

namespace Database\Seeders;

use App\Models\Course;
use App\Models\WorkshopPackage;
use App\Models\WorkshopTopic;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class CourseCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Titles and prices are the ones you provided. Descriptions, syllabus and images are left empty on purpose.
        $certification = [
            ['AI Tools & ChatGPT', 'sparkles', 199],
            ['Cybersecurity Fundamentals', 'shield-check', 299],
            ['Python Programming', 'code', 399],
            ['Web Development', 'globe', 499],
            ['PHP & Laravel', 'code', 499],
            ['WordPress Development', 'layers', 299],
            ['Graphic Designing', 'palette', 399],
            ['Video Editing', 'video', 399],
            ['Digital Marketing', 'megaphone', 399],
            ['Power BI Fundamentals', 'trending-up', 499],
        ];

        foreach ($certification as $i => [$title, $icon, $fee]) {
            Course::firstOrCreate(
                ['type' => 'certification', 'slug' => Str::slug($title)],
                ['title' => $title, 'icon' => $icon, 'fee' => $fee, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        // No fees were provided for classroom training, so none are set.
        $training = [
            ['Full Stack Web Development', 'globe'],
            ['PHP & Laravel Development', 'code'],
            ['Python Programming', 'code'],
            ['Cybersecurity', 'shield-check'],
            ['WordPress Development', 'layers'],
            ['Graphic Designing', 'palette'],
            ['Video Editing', 'video'],
            ['Digital Marketing', 'megaphone'],
            ['AI Tools & Applications', 'sparkles'],
            ['Power BI & Data Analytics', 'trending-up'],
        ];

        foreach ($training as $i => [$title, $icon]) {
            Course::firstOrCreate(
                ['type' => 'training', 'slug' => Str::slug($title)],
                ['title' => $title, 'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $topics = [
            ['AI & ChatGPT', 'sparkles'],
            ['Cybersecurity Awareness', 'shield-check'],
            ['Web Development', 'globe'],
            ['Python Programming', 'code'],
            ['Cloud Computing & AI', 'cloud'],
            ['Digital Marketing', 'megaphone'],
            ['Power BI & Data Analytics', 'trending-up'],
            ['Graphic Designing', 'palette'],
            ['WordPress Development', 'layers'],
            ['IT Career Guidance', 'compass'],
        ];

        foreach ($topics as $i => [$name, $icon]) {
            WorkshopTopic::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'icon' => $icon, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $packages = [
            ['Awareness Session', '2–3 Hours', 1500],
            ['Basic Workshop', '1 Day', 3000],
            ['Technical Bootcamp', '3 Days', 5000],
            ['Advanced Bootcamp', '5 Days', 8000],
        ];

        foreach ($packages as $i => [$name, $duration, $fee]) {
            WorkshopPackage::firstOrCreate(
                ['slug' => Str::slug($name)],
                ['name' => $name, 'duration_label' => $duration, 'starting_fee' => $fee, 'sort_order' => $i + 1, 'is_active' => true]
            );
        }

        $this->command?->info('Course catalogue ready: 10 certification, 10 training, 10 workshop topics, 4 packages.');
    }
}
