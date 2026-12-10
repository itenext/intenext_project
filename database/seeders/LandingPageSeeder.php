<?php

namespace Database\Seeders;

use App\Models\Page;
use Illuminate\Database\Seeder;

class LandingPageSeeder extends Seeder
{
    /**
     * Creates EMPTY, INACTIVE page records only. Nothing is published until real content is written
     * in the admin panel, so no thin or placeholder pages ever reach Google.
     */
    public function run(): void
    {
        $landing = [
            'software-company-in-patna' => 'Software Company in Patna',
            'it-company-in-bihar' => 'IT Company in Bihar',
            'software-development-company-in-bihar' => 'Software Development Company in Bihar',
            'digital-marketing-company-in-patna' => 'Digital Marketing Company in Patna',
            'website-development-in-bihar' => 'Website Development in Bihar',
            'school-erp-software-in-bihar' => 'School ERP Software in Bihar',
            'hospital-management-software-in-patna' => 'Hospital Management Software in Patna',
            'e-governance-solutions-in-bihar' => 'E-Governance Solutions in Bihar',
        ];

        foreach ($landing as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['type' => 'landing', 'title' => $title, 'is_active' => false]);
        }

        $legal = [
            'privacy-policy' => 'Privacy Policy',
            'terms-and-conditions' => 'Terms & Conditions',
        ];

        foreach ($legal as $slug => $title) {
            Page::firstOrCreate(['slug' => $slug], ['type' => 'static', 'title' => $title, 'is_active' => false]);
        }

        $this->command?->info('Landing and legal page records ready (inactive until content is added).');
    }
}
