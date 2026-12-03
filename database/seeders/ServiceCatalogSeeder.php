<?php

namespace Database\Seeders;

use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class ServiceCatalogSeeder extends Seeder
{
    public function run(): void
    {
        // Category slugs match config/intenext.php so header/footer links keep working.
        $catalog = [
            [
                'name' => 'Software & Application Development',
                'slug' => 'software-development',
                'icon' => 'code',
                'short' => 'Custom software, ERP, CRM and automation built around how your organisation works.',
                'services' => [
                    'Custom Software',
                    'CRM & ERP',
                    'School Management Software',
                    'Hospital Management Software',
                    'HRMS & Payroll',
                    'Inventory Management',
                    'Business Automation',
                    'AI Applications',
                ],
            ],
            [
                'name' => 'Website & E-commerce Development',
                'slug' => 'website-development',
                'icon' => 'globe',
                'short' => 'Fast, secure and search-friendly websites, online stores and web applications.',
                'services' => [
                    'Corporate Websites',
                    'Dynamic Websites',
                    'E-commerce',
                    'B2B & B2C Platforms',
                    'Marketplace',
                    'Web Applications',
                ],
            ],
            [
                'name' => 'Digital Marketing',
                'slug' => 'digital-marketing',
                'icon' => 'megaphone',
                'short' => 'Search, social and performance marketing focused on measurable enquiries.',
                'services' => [
                    'SEO',
                    'Google Ads',
                    'Social Media Marketing',
                    'Facebook & Instagram Ads',
                    'Lead Generation',
                    'Content Marketing',
                    'Local SEO',
                ],
            ],
            [
                'name' => 'Branding & Creative Studio',
                'slug' => 'branding-creative-studio',
                'icon' => 'palette',
                'short' => 'Brand identity, design and video content that makes your business memorable.',
                'services' => [
                    'Logo Design',
                    'Brand Identity',
                    'Graphic Design',
                    'Social Media Creatives',
                    'Video Editing',
                    'Reels Production',
                    'UI/UX Design',
                ],
            ],
            [
                'name' => 'Communication & Automation',
                'slug' => 'communication-automation',
                'icon' => 'radio',
                'short' => 'Messaging, calling and workflow tools that keep you connected with customers.',
                'services' => [
                    'Bulk SMS',
                    'Voice Call & IVR',
                    'WhatsApp Integration',
                    'Email Automation',
                    'AI Chatbots',
                    'Workflow Automation',
                ],
            ],
            [
                'name' => 'E-Governance Solutions',
                'slug' => 'e-governance-solutions',
                'icon' => 'landmark',
                'short' => 'Digital systems for departments and institutions: records, files and citizen services.',
                'services' => [
                    'E-Office',
                    'File Tracking',
                    'Digital Records',
                    'Online Application Portals',
                    'Department Management',
                    'Citizen Service Platforms',
                    'Cybersecurity Awareness',
                ],
            ],
        ];

        foreach ($catalog as $i => $row) {
            $category = ServiceCategory::updateOrCreate(
                ['slug' => $row['slug']],
                [
                    'name' => $row['name'],
                    'icon' => $row['icon'],
                    'short_description' => $row['short'],
                    'sort_order' => $i + 1,
                    'is_active' => true,
                ]
            );

            foreach ($row['services'] as $j => $name) {
                Service::updateOrCreate(
                    ['slug' => Str::slug($name)],
                    [
                        'service_category_id' => $category->id,
                        'name' => $name,
                        'sort_order' => $j + 1,
                        'is_active' => true,
                    ]
                );
            }
        }
    }
}
