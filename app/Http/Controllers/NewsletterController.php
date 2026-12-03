<?php

namespace App\Http\Controllers;

use App\Models\NewsletterSubscriber;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;

class NewsletterController extends Controller
{
    public function store(Request $request): RedirectResponse
    {
        $message = 'Thank you for subscribing.';

        // Honeypot for bots.
        if ($request->filled('website')) {
            return back()->with('newsletter', $message)->withFragment('newsletter');
        }

        $data = $request->validateWithBag('newsletter', [
            'email' => ['required', 'email:rfc', 'max:190'],
        ]);

        $subscriber = NewsletterSubscriber::firstOrNew(['email' => strtolower($data['email'])]);

        if (! $subscriber->exists || ! $subscriber->is_active) {
            $subscriber->is_active = true;
            $subscriber->subscribed_at = now();
            $subscriber->unsubscribed_at = null;
            $subscriber->save();
        }

        // Same message for new and existing subscribers, so emails are not revealed.
        return back()->with('newsletter', $message)->withFragment('newsletter');
    }
}
