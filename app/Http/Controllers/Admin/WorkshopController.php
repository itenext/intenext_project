<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\WorkshopPackage;
use App\Models\WorkshopTopic;
use App\Support\Activity;
use App\Support\Icons;
use App\Support\Nav;
use App\Support\Slug;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class WorkshopController extends Controller
{
    private const PRICE_ROLES = ['super_admin', 'admin'];

    public function index(Request $request): View
    {
        return view('admin.workshops.index', [
            'topics' => WorkshopTopic::orderBy('sort_order')->orderBy('name')->get(),
            'packages' => WorkshopPackage::orderBy('sort_order')->orderBy('name')->get(),
            'icons' => Icons::CHOICES,
            'canPrice' => $this->canPrice($request),
            'nextTopicOrder' => (int) WorkshopTopic::max('sort_order') + 1,
            'nextPackageOrder' => (int) WorkshopPackage::max('sort_order') + 1,
        ]);
    }

    // ----- Topics -----

    public function storeTopic(Request $request): RedirectResponse
    {
        $data = $this->validatedTopic($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(WorkshopTopic::class, null, $data['name'], null, 'topic');

        $topic = WorkshopTopic::create($data);

        Nav::flush();
        Activity::log('workshop_topic_created', "Created workshop topic {$topic->name}", $topic);

        return back()->with('success', 'Topic added.');
    }

    public function updateTopic(Request $request, WorkshopTopic $topic): RedirectResponse
    {
        $data = $this->validatedTopic($request, $topic);
        $data['slug'] = $data['slug'] ?? $topic->slug;

        $topic->update($data);

        Nav::flush();
        Activity::log('workshop_topic_updated', "Updated workshop topic {$topic->name}", $topic);

        return back()->with('success', 'Topic saved.');
    }

    public function destroyTopic(Request $request, WorkshopTopic $topic): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $topic->name;
        $topic->delete();

        Nav::flush();
        Activity::log('workshop_topic_deleted', "Deleted workshop topic {$name}");

        return back()->with('success', 'Topic deleted.');
    }

    // ----- Packages -----

    public function storePackage(Request $request): RedirectResponse
    {
        $data = $this->validatedPackage($request);
        $data['slug'] = $data['slug'] ?? Slug::unique(WorkshopPackage::class, null, $data['name'], null, 'package');

        $package = WorkshopPackage::create($data);

        Nav::flush();
        Activity::log('workshop_package_created', "Created workshop package {$package->name}", $package);

        return back()->with('success', 'Package added.');
    }

    public function updatePackage(Request $request, WorkshopPackage $package): RedirectResponse
    {
        $data = $this->validatedPackage($request, $package);
        $data['slug'] = $data['slug'] ?? $package->slug;

        $oldFee = $package->starting_fee;
        $package->update($data);

        Nav::flush();
        Activity::log('workshop_package_updated', "Updated workshop package {$package->name}", $package);

        if (array_key_exists('starting_fee', $data) && (float) $oldFee !== (float) $package->starting_fee) {
            Activity::log('price_changed', "Changed the starting fee of {$package->name} (workshop)", $package, [
                'from' => $oldFee === null ? null : (float) $oldFee,
                'to' => $package->starting_fee === null ? null : (float) $package->starting_fee,
            ]);
        }

        return back()->with('success', 'Package saved.');
    }

    public function destroyPackage(Request $request, WorkshopPackage $package): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $package->name;
        $package->delete();

        Nav::flush();
        Activity::log('workshop_package_deleted', "Deleted workshop package {$name}");

        return back()->with('success', 'Package deleted.');
    }

    private function canPrice(Request $request): bool
    {
        return in_array($request->user()->role, self::PRICE_ROLES, true);
    }

    private function validatedTopic(Request $request, ?WorkshopTopic $topic = null): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('workshop_topics', 'slug')->ignore($topic?->id)],
            'icon' => ['nullable', Rule::in(Icons::keys())],
            'short_description' => ['nullable', 'string', 'max:300'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another topic already uses this URL name.',
            'icon.in' => 'Please choose an icon from the list.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    private function validatedPackage(Request $request, ?WorkshopPackage $package = null): array
    {
        $rules = [
            'name' => ['required', 'string', 'max:120'],
            'slug' => ['nullable', 'string', 'max:150', 'regex:/^[a-z0-9]+(?:-[a-z0-9]+)*$/', Rule::unique('workshop_packages', 'slug')->ignore($package?->id)],
            'duration_label' => ['required', 'string', 'max:60'],
            'description' => ['nullable', 'string', 'max:400'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ];

        if ($this->canPrice($request)) {
            $rules['starting_fee'] = ['nullable', 'numeric', 'min:0', 'max:1000000', 'decimal:0,2'];
        }

        $data = $request->validate($rules, [
            'slug.regex' => 'The URL name may only contain lowercase letters, numbers and single hyphens.',
            'slug.unique' => 'Another package already uses this URL name.',
            'duration_label.required' => 'Enter the duration, for example "1 Day".',
            'starting_fee.numeric' => 'The fee must be a number.',
            'starting_fee.min' => 'The fee cannot be negative.',
            'starting_fee.decimal' => 'The fee can have at most 2 decimal places.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        if (array_key_exists('starting_fee', $data)) {
            $data['starting_fee'] = filled($data['starting_fee']) ? $data['starting_fee'] : null;
        }

        return $data;
    }
}
