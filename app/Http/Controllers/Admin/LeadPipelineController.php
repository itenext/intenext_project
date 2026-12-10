<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Enquiry;
use Illuminate\Contracts\View\View;

class LeadPipelineController extends Controller
{
    private const PER_COLUMN = 12;

    public function __invoke(): View
    {
        $totals = Enquiry::query()->selectRaw('status, COUNT(*) as total')->groupBy('status')->pluck('total', 'status');

        $columns = [];
        foreach (Enquiry::STATUSES as $status => $label) {
            $columns[$status] = [
                'label' => $label,
                'total' => (int) ($totals[$status] ?? 0),
                'items' => Enquiry::with(['service', 'assignee'])
                    ->where('status', $status)
                    ->latest()
                    ->limit(self::PER_COLUMN)
                    ->get(),
            ];
        }

        return view('admin.leads.index', ['columns' => $columns, 'perColumn' => self::PER_COLUMN]);
    }
}
