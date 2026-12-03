<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Blog;
use App\Models\Brand;
use App\Models\Enquiry;
use App\Models\Project;
use App\Models\Service;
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
            ['services', 'Manage Services', 'briefcase'],
            ['portfolio', 'Manage Portfolio', 'folder-kanban'],
            ['blogs', 'Write a Blog Post', 'newspaper'],
            ['brands', 'Manage Brands', 'badge-check'],
            ['settings', 'Website Settings', 'settings'],
        ])
            ->filter(fn($a) => $can($a[0]))
            ->map(fn($a) => ['label' => $a[1], 'icon' => $a[2], 'url' => AdminAccess::url($a[0])])
            ->values();

        return view('admin.dashboard', compact('cards', 'chart', 'recent', 'actions'));
    }
}
