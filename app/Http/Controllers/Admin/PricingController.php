<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Course;
use App\Models\WorkshopPackage;
use App\Support\Activity;
use App\Support\Money;
use App\Support\Nav;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class PricingController extends Controller
{
    public function index(): View
    {
        return view('admin.pricing.index', [
            'certification' => Course::where('type', 'certification')->orderBy('sort_order')->orderBy('title')->get(),
            'training' => Course::where('type', 'training')->orderBy('sort_order')->orderBy('title')->get(),
            'packages' => WorkshopPackage::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'courses' => ['nullable', 'array'],
            'courses.*.fee' => ['nullable', 'numeric', 'min:0', 'max:1000000', 'decimal:0,2'],
            'courses.*.fee_note' => ['nullable', 'string', 'max:100'],
            'packages' => ['nullable', 'array'],
            'packages.*.fee' => ['nullable', 'numeric', 'min:0', 'max:1000000', 'decimal:0,2'],
        ], [
            'courses.*.fee.numeric' => 'Every fee must be a number.',
            'courses.*.fee.min' => 'A fee cannot be negative.',
            'courses.*.fee.decimal' => 'A fee can have at most 2 decimal places.',
            'packages.*.fee.numeric' => 'Every fee must be a number.',
            'packages.*.fee.min' => 'A fee cannot be negative.',
            'packages.*.fee.decimal' => 'A fee can have at most 2 decimal places.',
        ]);

        $courses = Course::whereIn('id', array_keys($data['courses'] ?? []))->get()->keyBy('id');
        $packages = WorkshopPackage::whereIn('id', array_keys($data['packages'] ?? []))->get()->keyBy('id');

        // Check everything first so a mistake changes nothing.
        $problems = [];
        foreach ($data['courses'] ?? [] as $id => $row) {
            $course = $courses[$id] ?? null;
            $fee = filled($row['fee'] ?? null) ? (float) $row['fee'] : null;

            if ($course && $course->is_active && $course->type === 'certification' && ($fee ?? 0) <= 0) {
                $problems[] = "\"{$course->title}\" is published, so it needs a fee above zero. Unpublish it first if it should have no fee.";
            }
        }

        if ($problems) {
            throw ValidationException::withMessages(['courses' => $problems]);
        }

        $changes = [];

        DB::transaction(function () use ($data, $courses, $packages, &$changes) {
            foreach ($data['courses'] ?? [] as $id => $row) {
                $course = $courses[$id] ?? null;
                if (! $course) {
                    continue;
                }

                $newFee = filled($row['fee'] ?? null) ? (float) $row['fee'] : null;
                $newNote = filled($row['fee_note'] ?? null) ? trim($row['fee_note']) : null;
                $oldFee = $course->fee === null ? null : (float) $course->fee;

                if ($oldFee !== $newFee) {
                    $changes[] = ['item' => $course->title, 'from' => $oldFee, 'to' => $newFee];
                }

                if ($oldFee !== $newFee || $course->fee_note !== $newNote) {
                    $course->update(['fee' => $newFee, 'fee_note' => $newNote]);
                }
            }

            foreach ($data['packages'] ?? [] as $id => $row) {
                $package = $packages[$id] ?? null;
                if (! $package) {
                    continue;
                }

                $newFee = filled($row['fee'] ?? null) ? (float) $row['fee'] : null;
                $oldFee = $package->starting_fee === null ? null : (float) $package->starting_fee;

                if ($oldFee !== $newFee) {
                    $changes[] = ['item' => $package->name . ' (workshop)', 'from' => $oldFee, 'to' => $newFee];
                    $package->update(['starting_fee' => $newFee]);
                }
            }
        });

        Nav::flush();

        if ($changes) {
            Activity::log('pricing_updated', count($changes) . ' price(s) changed', null, ['changes' => $changes]);
        }

        $message = $changes
            ? count($changes) . ' price(s) updated.'
            : 'No prices were changed.';

        return redirect()->route('admin.pricing.index')->with('success', $message);
    }
}
