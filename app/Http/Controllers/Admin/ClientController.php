<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Admin\Concerns\StoresImage;
use App\Http\Controllers\Controller;
use App\Models\Client;
use App\Models\Industry;
use App\Support\Activity;
use App\Support\Nav;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use RuntimeException;

class ClientController extends Controller
{
    use StoresImage;

    public function index(Request $request): View
    {
        $q = is_string($request->query('q')) ? trim($request->query('q')) : '';
        $status = is_string($request->query('status')) ? $request->query('status') : '';
        $like = '%' . addcslashes($q, '%_\\') . '%';

        $clients = Client::query()
            ->with('industry')
            ->when($q !== '', fn($query) => $query->where('name', 'like', $like))
            ->when($status === 'active', fn($query) => $query->where('is_active', true))
            ->when($status === 'hidden', fn($query) => $query->where('is_active', false))
            ->orderBy('sort_order')
            ->orderBy('name')
            ->paginate(20)
            ->withQueryString();

        return view('admin.clients.index', [
            'clients' => $clients,
            'q' => $q,
            'status' => $status,
            'total' => Client::count(),
        ]);
    }

    public function create(): View
    {
        $client = new Client([
            'sort_order' => (int) Client::max('sort_order') + 1,
            'is_active' => true,
            'is_featured' => false,
        ]);

        return view('admin.clients.form', ['client' => $client, 'industries' => Industry::orderBy('name')->get(['id', 'name'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $logo = $this->storeImage($request, 'logo', 'clients', $data['name'] . ' logo');
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }

        unset($data['logo']);
        $client = Client::create($data + ['logo' => $logo]);

        Nav::flush();
        Activity::log('client_created', "Created client {$client->name}", $client);

        return redirect()->route('admin.clients.edit', $client)->with('success', 'Client created.');
    }

    public function edit(Client $client): View
    {
        return view('admin.clients.form', ['client' => $client, 'industries' => Industry::orderBy('name')->get(['id', 'name'])]);
    }

    public function update(Request $request, Client $client): RedirectResponse
    {
        $data = $this->validated($request);

        try {
            $newLogo = $this->storeImage($request, 'logo', 'clients', $data['name'] . ' logo');
        } catch (RuntimeException $e) {
            return back()->withInput()->withErrors(['logo' => $e->getMessage()]);
        }

        unset($data['logo']);
        $client->fill($data);

        if ($newLogo) {
            $client->logo = $newLogo; // the old logo stays in the Media Library
        } elseif ($request->boolean('remove_logo')) {
            $client->logo = null;
        }

        $client->save();

        Nav::flush();
        Activity::log('client_updated', "Updated client {$client->name}", $client);

        return redirect()->route('admin.clients.edit', $client)->with('success', 'Client saved.');
    }

    public function destroy(Request $request, Client $client): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $name = $client->name;
        $client->delete(); // projects and testimonials are kept; they just lose the client link

        Nav::flush();
        Activity::log('client_deleted', "Deleted client {$name}");

        return redirect()->route('admin.clients.index')->with('success', 'Client deleted.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:150'],
            'website_url' => ['nullable', 'url:http,https', 'max:255'],
            'industry_id' => ['nullable', Rule::exists('industries', 'id')],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
            'logo' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'website_url.url' => 'Enter a full website address starting with http:// or https://.',
            'industry_id.exists' => 'Please choose a valid industry.',
            'logo.mimes' => 'The logo must be a JPG, PNG or WebP image.',
            'logo.max' => 'The logo must be 5 MB or smaller.',
            'logo.uploaded' => 'The logo could not be uploaded. It may be larger than the server limit.',
        ]);

        $data['is_active'] = $request->boolean('is_active');
        $data['is_featured'] = $request->boolean('is_featured');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);
        $data['industry_id'] = $data['industry_id'] ?? null;

        return $data;
    }
}
