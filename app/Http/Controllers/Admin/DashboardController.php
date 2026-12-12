<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Certificate;
use App\Models\Enquiry;
use App\Models\Enrollment;
use App\Models\Project;
use App\Models\Service;
use App\Models\Student;
use App\Models\TrainingApplication;
use App\Models\TrainingBatch;
use App\Models\WorkshopEnquiry;
use App\Models\WorkshopQuotation;
use App\Support\AdminAccess;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function __invoke(Request $request): View
    {
        $user = $request->user();
        $can = fn(string $module) => AdminAccess::can($user, $module);

        // Each role only gets the numbers it is allowed to see.
        $cards = [];

        if ($can('enquiries')) {
            $cards[] = ['label' => 'Total Enquiries', 'value' => Enquiry::count(), 'icon' => 'inbox'];
            $cards[] = ['label' => 'New Leads', 'value' => Enquiry::where('status', 'new')->count(), 'icon' => 'user-plus'];
        }
        if ($can('portfolio')) {
            $cards[] = ['label' => 'Total Projects', 'value' => Project::count(), 'icon' => 'folder-kanban'];
        }
        if ($can('services')) {
            $cards[] = ['label' => 'Total Services', 'value' => Service::count(), 'icon' => 'briefcase'];
        }
        if ($can('brands')) {
            $cards[] = ['label' => 'Total Brands', 'value' => Brand::count(), 'icon' => 'badge-check'];
        }
        if ($can('blogs')) {
            $cards[] = ['label' => 'Published Blogs', 'value' => Blog::published()->reorder()->count(), 'icon' => 'newspaper'];
        }

        // Courses & Programs numbers (admin and super admin only, see AdminAccess).
        $courseCards = [];

        if ($can('students')) {
            $courseCards[] = ['label' => 'Registered Students', 'value' => Student::count(), 'icon' => 'users'];
        }
        if ($can('enrollments')) {
            $courseCards[] = ['label' => 'Student Enrolments', 'value' => Enrollment::count(), 'icon' => 'user-check'];
        }
        if ($can('certificates')) {
            $courseCards[] = ['label' => 'Certificates Issued', 'value' => Certificate::where('status', 'valid')->count(), 'icon' => 'award'];
        }
        if ($can('batches')) {
            $courseCards[] = ['label' => 'Active Training Batches', 'value' => TrainingBatch::where('is_active', true)->whereIn('status', ['open', 'running'])->count(), 'icon' => 'calendar-days'];
        }
        if ($can('training_enquiries')) {
            $courseCards[] = ['label' => 'New Training Applications', 'value' => TrainingApplication::where('status', 'new')->count(), 'icon' => 'inbox'];
        }
        if ($can('workshop_enquiries')) {
            $courseCards[] = ['label' => 'New Workshop Enquiries', 'value' => WorkshopEnquiry::where('status', 'new')->count(), 'icon' => 'school'];
        }
        if ($can('quotations')) {
            $courseCards[] = ['label' => 'Quotations Awaiting Reply', 'value' => WorkshopQuotation::where('status', 'sent')->count(), 'icon' => 'file-text'];
        }

        $recentTraining = $can('training_enquiries')
            ? TrainingApplication::with('course')->latest('id')->limit(5)->get() : collect();
        $recentWorkshops = $can('workshop_enquiries')
            ? WorkshopEnquiry::latest('id')->limit(5)->get() : collect();

        $chart = null;
        $recent = collect();

        if ($can('enquiries')) {
            // Enquiries per month for the last 12 months (months with none show 0).
            $start = now()->startOfMonth()->subMonths(11);

            $rows = Enquiry::query()
                ->where('created_at', '>=', $start)
                ->selectRaw("DATE_FORMAT(created_at, '%Y-%m') as ym, COUNT(*) as total")
                ->groupBy('ym')
                ->pluck('total', 'ym');

            $labels = [];
            $values = [];
            for ($i = 0; $i < 12; $i++) {
                $month = $start->copy()->addMonths($i);
                $labels[] = $month->format('M Y');
                $values[] = (int) ($rows[$month->format('Y-m')] ?? 0);
            }
            $chart = ['labels' => $labels, 'values' => $values, 'total' => array_sum($values)];

            $recent = Enquiry::with('service')->latest()->limit(8)->get();
        }

        $actions = collect([
            ['enquiries', 'View Enquiries', 'inbox'],
            ['training_enquiries', 'Training Applications', 'inbox'],
            ['workshop_enquiries', 'Workshop Enquiries', 'school'],
            ['certificates', 'Certificates', 'award'],
            ['services', 'Manage Services', 'briefcase'],
            ['portfolio', 'Manage Portfolio', 'folder-kanban'],
            ['blogs', 'Write a Blog Post', 'newspaper'],
            ['brands', 'Manage Brands', 'badge-check'],
            ['settings', 'Website Settings', 'settings'],
        ])
            ->filter(fn($a) => $can($a[0]))
            ->map(fn($a) => ['label' => $a[1], 'icon' => $a[2], 'url' => AdminAccess::url($a[0])])
            ->values();

        return view('admin.dashboard', compact(
            'cards',
            'courseCards',
            'chart',
            'recent',
            'recentTraining',
            'recentWorkshops',
            'actions'
        ));
    }
}
