<?php

namespace App\Http\Controllers;

use App\Models\WorkshopEnquiry;
use App\Models\WorkshopPackage;
use App\Models\WorkshopTopic;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Validation\Rule;

class WorkshopEnquiryController extends Controller
{
    private function topics()
    {
        return WorkshopTopic::where('is_active', true)->orderBy('sort_order')->orderBy('name')->get();
    }

    public function show()
    {
        return view('courses.workshops.enquiry', [
            'topics' => $this->topics(),
            'packages' => WorkshopPackage::active()->ordered()->get(),
        ]);
    }

    public function store(Request $request)
    {
        $thanks = 'Thank you! Your workshop enquiry has been received. Our team will contact you soon and send a quotation.';

        // Honeypot: bots fill this hidden field, people never see it.
        if ($request->filled('website')) {
            return redirect()->route('courses.workshops.enquiry')->with('success', $thanks);
        }

        $data = $request->validate([
            'college_name' => ['required', 'string', 'max:200'],
            'institution_type' => ['required', 'in:government,private'],
            'address' => ['required', 'string', 'max:500'],
            'contact_person' => ['required', 'string', 'max:120'],
            'designation' => ['nullable', 'string', 'max:120'],
            'email' => ['required', 'email:rfc', 'max:150'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s]{10,15}$/'],
            'topic_id' => ['required', Rule::exists('workshop_topics', 'id')->where('is_active', true)],
            'package_id' => ['nullable', Rule::exists('workshop_packages', 'id')->where('is_active', true)],
            'students_count' => ['nullable', 'integer', 'min:1', 'max:10000'],
            'preferred_date' => ['nullable', 'date', 'after_or_equal:today'],
            'requirements' => ['nullable', 'string', 'max:2000'],
        ], [
            'phone.regex' => 'Please enter a valid mobile number (10 to 15 digits).',
            'topic_id.required' => 'Please choose a workshop topic.',
        ]);

        $topic = WorkshopTopic::find($data['topic_id']);
        $package = ! empty($data['package_id']) ? WorkshopPackage::find($data['package_id']) : null;

        // Same college and topic still open: do not create a second record.
        $duplicate = WorkshopEnquiry::where('email', $data['email'])->where('topic_id', $topic->id)
            ->whereIn('status', ['new', 'contacted', 'quotation_sent'])->exists();

        if (! $duplicate) {
            $enquiry = WorkshopEnquiry::create($data + [
                'topic_name' => $topic->name,
                'duration' => $package ? $package->name . ' (' . $package->duration_label . ')' : null,
                'status' => 'new',
                'ip_address' => $request->ip(),
            ]);

            $this->notifyAdmin($enquiry);
        }

        return redirect()->route('courses.workshops.enquiry')->with('success', $thanks);
    }

    private function notifyAdmin(WorkshopEnquiry $e): void
    {
        $to = config('intenext.email');
        if (! $to) {
            return;
        }

        try {
            $body = "New college workshop enquiry\n\n"
                . "College: {$e->college_name} ({$e->institution_type})\n"
                . "Contact: {$e->contact_person}" . ($e->designation ? ", {$e->designation}" : '') . "\n"
                . "Email: {$e->email}\nMobile: {$e->phone}\n"
                . "Topic: {$e->topic_name}\n"
                . 'Package: ' . ($e->duration ?: '-') . "\n"
                . 'Students: ' . ($e->students_count ?: '-') . "\n\n"
                . 'Open in admin: ' . url('/admin/workshop-enquiries/' . $e->id);

            Mail::raw($body, fn($m) => $m->to($to)->subject('New workshop enquiry: ' . $e->college_name));
        } catch (\Throwable $ex) {
            report($ex);
        }
    }
}
