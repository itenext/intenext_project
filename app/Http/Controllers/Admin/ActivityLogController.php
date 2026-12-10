<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ActivityLog;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\Request;

class ActivityLogController extends Controller
{
    public function index(Request $request): View
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $str = fn(string $key) => is_string($request->query($key)) ? trim($request->query($key)) : '';

        $q = $str('q');
        $action = $str('action');
        $user = $str('user');
        $from = $str('from');
        $to = $str('to');
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $logs = ActivityLog::query()
            ->with('user')
            ->when($q !== '', fn($query) => $query->where('description', 'like', $like))
            ->when($action !== '', fn($query) => $query->where('action', $action))
            ->when($user === 'visitor', fn($query) => $query->whereNull('user_id'))
            ->when(ctype_digit($user), fn($query) => $query->where('user_id', (int) $user))
            ->when($from !== '', fn($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('id')
            ->paginate(30)
            ->withQueryString();

        return view('admin.logs.index', [
            'logs' => $logs,
            'q' => $q,
            'action' => $action,
            'user' => $user,
            'from' => $from,
            'to' => $to,
            'actions' => ActivityLog::query()->select('action')->distinct()->orderBy('action')->pluck('action'),
            'users' => User::orderBy('name')->get(['id', 'name']),
            'failedLast24h' => ActivityLog::where('action', 'login_failed')->where('created_at', '>=', now()->subDay())->count(),
            'total' => ActivityLog::count(),
        ]);
    }
}
