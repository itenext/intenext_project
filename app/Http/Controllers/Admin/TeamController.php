<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\TeamMember;
use App\Support\Activity;
use App\Support\Nav;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use RuntimeException;

class TeamController extends Controller
{
    use StoresImage;

    public function index(): View
    {
        return view('admin.team.index', [
            'members' => TeamMember::orderBy('sort_order')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        $member = new TeamMember([
            'sort_order' => (int) TeamMember::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return view('admin.team.form', ['member' => $member]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $photo = $this->storeImage($request, 'photo', 'team', $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
        }

        unset($data['photo']);
        $member = TeamMember::create($data + ['photo' => $photo]);

        Nav::flush();
        Activity::log('team_created', "Added team member {$member->name}", $member);

        return redirect()->route('admin.team.edit', $member)->with('success', 'Team member added.');
    }

    public function edit(TeamMember $member): View
    {
        return view('admin.team.form', ['member' => $member]);
    }

    public function update(Request $request, TeamMember $member): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $newPhoto = $this->storeImage($request, 'photo', 'team', $data['name']);
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['photo' => $e->getMessage()]);
        }

        unset($data['photo']);
        $member->fill($data);

        if ($newPhoto) {
            $member->photo = $newPhoto;
        } elseif ($request->boolean('remove_photo')) {
            $member->photo = null;
        }

        $member->save();

        Nav::flush();
        Activity::log('team_updated', "Updated team member {$member->name}", $member);

        return redirect()->route('admin.team.edit', $member)->with('success', 'Team member saved.');
    }

    public function destroy(Request $request, TeamMember $member): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $member->name;
        $member->delete();

        Nav::flush();
        Activity::log('team_deleted', "Deleted team member {$name}");

        return redirect()->route('admin.team.index')->with('success', 'Team member deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'bio' => ['nullable', 'string', 'max:600'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'linkedin_url' => ['nullable', 'url:http,https', 'max:255'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'photo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'linkedin_url.url' => 'Enter a full link starting with http:// or https://.',
            'photo.mimes' => 'The photo must be a JPG, PNG or WebP image.',
            'photo.max' => 'The photo must be 5 MB or smaller.',
            'photo.uploaded' => 'The photo could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }
}
