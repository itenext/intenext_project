<?php

namespace App\Http\Controllers;

use App\Mail\NewEnquiryNotification;
use App\Models\Enquiry;
use App\Models\Location;
use App\Models\Service;
use App\Models\ServiceCategory;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class EnquiryController extends Controller
{
    private const BUDGETS = [
        'Under ₹25,000',
        '₹25,000 – ₹1,00,000',
        '₹1,00,000 – ₹5,00,000',
        'Above ₹5,00,000',
        'Not sure yet',
    ];

    public function contact(): View
    {
        return view('contact', $this->formData());
    }

    public function quote(Request $request): View
    {
        // /get-a-quote?service=crm-erp pre-selects that service.
        $selectedService = filled($request->query('service')) && is_string($request->query('service'))
            ? Service::active()->where('slug', $request->query('service'))->value('id')
            : null;

        return view('quote', $this->formData() + ['selectedService' => $selectedService]);
    }

    public function store(Request $request, string $source): RedirectResponse
    {
        // Honeypot: real people never fill this hidden field. Pretend success to bots.
        if ($request->filled('website')) {
            return $this->thanks($source);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'company' => ['nullable', 'string', 'max:150'],
            'email' => ['required', 'email:rfc', 'max:190'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'district' => ['nullable', Rule::in($this->districts())],
            'service_id' => ['nullable', 'integer', Rule::exists('services', 'id')->where('is_active', true)],
            'budget' => ['nullable', Rule::in(self::BUDGETS)],
            'message' => ['required', 'string', 'min:10', 'max:3000'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
            'message.min' => 'Please tell us a little more (at least 10 characters).',
        ]);

        $enquiry = Enquiry::create($data + [
            'source' => $source,
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        // First entry in the enquiry history.
        $enquiry->notes()->create([
            'type' => 'note',
            'note' => 'Enquiry received through the website (' . $source . ' form).',
        ]);

        $this->notifyTeam($enquiry);

        return $this->thanks($source);
    }

    /** Email the team AFTER the response is sent. A mail problem never breaks the form. */
    private function notifyTeam(Enquiry $enquiry): void
    {
        $to = config('intenext.notify_email');

        if (! $to) {
            return;
        }

        defer(function () use ($enquiry, $to) {
            try {
                Mail::to($to)->send(new NewEnquiryNotification($enquiry->loadMissing('service')));
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

    private function thanks(string $source): RedirectResponse
    {
        return redirect()
            ->route($source === 'quote' ? 'quote' : 'contact')
            ->with('success', 'Thank you. We have received your enquiry and will get back to you soon.');
    }

    private function districts(): array
    {
        return array_merge(
            Location::where('type', 'district')->orderBy('name')->pluck('name')->all(),
            ['Outside Bihar']
        );
    }

    private function formData(): array
    {
        return [
            'groups' => ServiceCategory::active()
                ->with(['services' => fn($q) => $q->where('is_active', true)->orderBy('sort_order')])
                ->get(),
            'districts' => $this->districts(),
            'budgets' => self::BUDGETS,
            'selectedService' => null,
        ];
    }
}
