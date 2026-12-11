<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\Payment;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    private function str(Request $request, string $key): string
    {
        return is_string($request->query($key)) ? trim($request->query($key)) : '';
    }

    private function filtered(Request $request): Builder
    {
        $request->validate([
            'from' => ['nullable', 'date_format:Y-m-d'],
            'to' => ['nullable', 'date_format:Y-m-d'],
        ]);

        $q = $this->str($request, 'q');
        $course = $this->str($request, 'course');
        $status = $this->str($request, 'status');
        $from = $this->str($request, 'from');
        $to = $this->str($request, 'to');
        $like = '%' . addcslashes($q, '%_\\') . '%';

        return Payment::query()
            ->with(['student', 'course'])
            ->when($q !== '', fn($query) => $query->where(fn($w) => $w
                ->where('razorpay_payment_id', 'like', $like)
                ->orWhere('razorpay_order_id', 'like', $like)
                ->orWhereHas('student', fn($s) => $s->where('name', 'like', $like)->orWhere('email', 'like', $like))))
            ->when(ctype_digit($course), fn($query) => $query->where('course_id', (int) $course))
            ->when(array_key_exists($status, Payment::STATUSES), fn($query) => $query->where('status', $status))
            ->when($from !== '', fn($query) => $query->whereDate('created_at', '>=', $from))
            ->when($to !== '', fn($query) => $query->whereDate('created_at', '<=', $to))
            ->latest('id');
    }

    public function index(Request $request): View
    {
        $base = $this->filtered($request);

        return view('admin.payments.index', [
            'payments' => (clone $base)->paginate(25)->withQueryString(),
            'courses' => Course::ofType('certification')->ordered()->get(['id', 'title']),
            'f' => [
                'q' => $this->str($request, 'q'),
                'course' => $this->str($request, 'course'),
                'status' => $this->str($request, 'status'),
                'from' => $this->str($request, 'from'),
                'to' => $this->str($request, 'to'),
            ],
            'paidTotal' => (clone $base)->reorder()->where('status', 'paid')->sum('amount'),
            'paidCount' => (clone $base)->reorder()->where('status', 'paid')->count(),
        ]);
    }

    public function export(Request $request): StreamedResponse
    {
        $query = $this->filtered($request);

        Activity::log('payments_exported', 'Exported payments to CSV');

        return response()->streamDownload(function () use ($query) {
            $out = fopen('php://output', 'w');
            fwrite($out, "\xEF\xBB\xBF");

            fputcsv($out, ['Date', 'Student', 'Email', 'Program', 'Amount (INR)', 'Status', 'Order ID', 'Payment ID'], ',', '"', '');

            $query->reorder()->chunkById(200, function ($rows) use ($out) {
                foreach ($rows as $p) {
                    fputcsv($out, array_map([$this, 'csvSafe'], [
                        ($p->paid_at ?? $p->created_at)->format('Y-m-d H:i'),
                        $p->student?->name,
                        $p->student?->email,
                        $p->course?->title,
                        number_format((float) $p->amount, 2, '.', ''),
                        Payment::STATUSES[$p->status] ?? $p->status,
                        $p->razorpay_order_id,
                        $p->razorpay_payment_id,
                    ]), ',', '"', '');
                }
            });

            fclose($out);
        }, 'payments-' . now()->format('Y-m-d-His') . '.csv', ['Content-Type' => 'text/csv; charset=UTF-8']);
    }

    /** Stops spreadsheet formula injection (cells starting with = + - @). */
    private function csvSafe(mixed $value): string
    {
        $value = (string) $value;

        return preg_match('/^[=+\-@\t\r]/', $value) ? "'" . $value : $value;
    }
}
