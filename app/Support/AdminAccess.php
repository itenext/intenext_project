<?php

namespace App\Support;

use App\Models\User;
use Illuminate\Support\Facades\Route;

class AdminAccess
{
    public const ROLES = [
        'super_admin' => 'Super Admin',
        'admin' => 'Admin',
        'editor' => 'Editor',
        'sales' => 'Sales',
    ];

    /**
     * The admin modules. When a module gets built, give it a route named
     * "admin.<key>.index" and it switches on in the sidebar automatically.
     */
    public const MODULES = [
        'dashboard' => ['label' => 'Dashboard', 'icon' => 'layout-dashboard', 'group' => 'Overview'],

        'homepage' => ['label' => 'Homepage', 'icon' => 'layout-template', 'group' => 'Website Content'],
        'about' => ['label' => 'About', 'icon' => 'info', 'group' => 'Website Content'],
        'pages' => ['label' => 'Pages', 'icon' => 'file-text', 'group' => 'Website Content'],
        'locations' => ['label' => 'Locations', 'icon' => 'map-pin', 'group' => 'Website Content'],
        'services' => ['label' => 'Services', 'icon' => 'briefcase', 'group' => 'Website Content'],
        'industries' => ['label' => 'Industries', 'icon' => 'factory', 'group' => 'Website Content'],
        'portfolio' => ['label' => 'Portfolio', 'icon' => 'folder-kanban', 'group' => 'Website Content'],
        'brands' => ['label' => 'Trusted Brands', 'icon' => 'badge-check', 'group' => 'Website Content'],
        'clients' => ['label' => 'Clients', 'icon' => 'building-2', 'group' => 'Website Content'],
        'testimonials' => ['label' => 'Testimonials', 'icon' => 'quote', 'group' => 'Website Content'],
        'team' => ['label' => 'Team', 'icon' => 'users', 'group' => 'Website Content'],

        'blogs' => ['label' => 'Blog Posts', 'icon' => 'newspaper', 'group' => 'Blog & Careers'],
        'blog_categories' => ['label' => 'Blog Categories', 'icon' => 'tags', 'group' => 'Blog & Careers'],
        'careers' => ['label' => 'Careers', 'icon' => 'user-plus', 'group' => 'Blog & Careers'],
        'applications' => ['label' => 'Job Applications', 'icon' => 'file-text', 'group' => 'Blog & Careers'],
        'events' => ['label' => 'Events', 'icon' => 'calendar', 'group' => 'Blog & Careers'],

        'courses' => ['label' => 'Courses', 'icon' => 'graduation-cap', 'group' => 'Courses & Programs'],
        'pricing' => ['label' => 'Course Pricing', 'icon' => 'indian-rupee', 'group' => 'Courses & Programs'],
        'materials' => ['label' => 'Learning Materials', 'icon' => 'book-open', 'group' => 'Courses & Programs'],
        'quiz' => ['label' => 'Quiz & Assessment', 'icon' => 'clipboard-list', 'group' => 'Courses & Programs'],
        'students' => ['label' => 'Students', 'icon' => 'users', 'group' => 'Courses & Programs'],
        'enrollments' => ['label' => 'Student Enrolments', 'icon' => 'user-check', 'group' => 'Courses & Programs'],
        'payments' => ['label' => 'Payments', 'icon' => 'indian-rupee', 'group' => 'Courses & Programs'],
        'certificates' => ['label' => 'Certificates', 'icon' => 'award', 'group' => 'Courses & Programs'],
        'batches' => ['label' => 'Training Batches', 'icon' => 'calendar-days', 'group' => 'Courses & Programs'],
        'training_enquiries' => ['label' => 'Training Enquiries', 'icon' => 'inbox', 'group' => 'Courses & Programs'],
        'attendance' => ['label' => 'Attendance', 'icon' => 'clipboard-check', 'group' => 'Courses & Programs'],
        'workshops' => ['label' => 'College Workshops', 'icon' => 'building-2', 'group' => 'Courses & Programs'],
        'workshop_enquiries' => ['label' => 'Workshop Enquiries', 'icon' => 'school', 'group' => 'Courses & Programs'],
        'quotations' => ['label' => 'Quotations', 'icon' => 'file-text', 'group' => 'Courses & Programs'],

        'enquiries' => ['label' => 'Enquiries', 'icon' => 'inbox', 'group' => 'Leads'],
        'leads' => ['label' => 'Lead Pipeline', 'icon' => 'trending-up', 'group' => 'Leads'],
        'chatbot_faqs' => ['label' => 'Chatbot FAQs', 'icon' => 'quote', 'group' => 'Leads'],

        'seo' => ['label' => 'SEO', 'icon' => 'search', 'group' => 'Marketing & System'],
        'media' => ['label' => 'Media Library', 'icon' => 'image', 'group' => 'Marketing & System'],
        'settings' => ['label' => 'Website Settings', 'icon' => 'settings', 'group' => 'Marketing & System'],
        'users' => ['label' => 'Admin Users', 'icon' => 'shield-check', 'group' => 'Marketing & System'],
        'logs' => ['label' => 'Activity Logs', 'icon' => 'activity', 'group' => 'Marketing & System'],
    ];

    /** Which role may open which module. */
    public static function allows(string $role, string $module): bool
    {
        if ($module === 'dashboard') {
            return true;
        }

        return match ($role) {
            'super_admin' => true,
            'admin' => ! in_array($module, ['settings', 'users', 'logs'], true),
            // Editors manage content but never prices or student data.
            'editor' => in_array($module, [
                'homepage',
                'about',
                'pages',
                'locations',
                'services',
                'industries',
                'portfolio',
                'brands',
                'clients',
                'testimonials',
                'team',
                'blogs',
                'blog_categories',
                'events',
                'courses',
                'materials',
                'quiz',
                'workshops',
                'chatbot_faqs',
                'media',
            ], true),
            'sales' => in_array($module, ['enquiries', 'leads'], true),
            default => false,
        };
    }

    public static function can(?User $user, string $module): bool
    {
        return $user !== null
            && (bool) $user->is_active
            && array_key_exists($module, self::MODULES)
            && self::allows((string) $user->role, $module);
    }

    /** Modules this user may see, grouped for the sidebar. */
    public static function groupedModulesFor(?User $user): array
    {
        $groups = [];

        foreach (self::MODULES as $key => $module) {
            if (self::can($user, $key)) {
                $groups[$module['group']][$key] = $module;
            }
        }

        return $groups;
    }

    /** URL of a module, or null while that module is not built yet. */
    public static function url(string $module): ?string
    {
        $name = $module === 'dashboard' ? 'admin.dashboard' : "admin.{$module}.index";

        return Route::has($name) ? route($name) : null;
    }

    public static function roleLabel(?string $role): string
    {
        return self::ROLES[$role] ?? 'Unknown';
    }
}
