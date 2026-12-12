<?php

namespace App\Http\Controllers;

use App\Mail\NewEnquiryNotification;
use App\Models\ChatbotFaq;
use App\Models\ChatbotUnanswered;
use App\Models\Enquiry;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class ChatbotController extends Controller
{
    /** Answer a quick-topic click (faq_id) or a typed question (message). */
    public function ask(Request $request): JsonResponse
    {
        $data = $request->validate([
            'faq_id' => ['nullable', 'integer', 'required_without:message'],
            'message' => ['nullable', 'string', 'max:200', 'required_without:faq_id'],
        ]);

        $faq = filled($data['faq_id'] ?? null)
            ? ChatbotFaq::active()->find($data['faq_id'])
            : $this->match((string) $data['message']);

        if (! $faq) {
            if (filled($data['message'] ?? null)) {
                $this->rememberUnanswered((string) $data['message']);
            }

            return response()->json(['found' => false]);
        }

        // Counter only: no timestamp change.
        ChatbotFaq::whereKey($faq->id)->toBase()->increment('times_shown');

        return response()->json([
            'found' => true,
            'faq_id' => $faq->id,
            'answer' => $faq->answer,
            'link_label' => $faq->link_label,
            'link_url' => $faq->link_url,
        ]);
    }

    /** A visitor leaves their details so the team can call back. Saved as a normal enquiry. */
    public function lead(Request $request): JsonResponse
    {
        // Honeypot: real people never fill this hidden field.
        if ($request->filled('website')) {
            return response()->json(['ok' => true]);
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'phone' => ['required', 'string', 'regex:/^[0-9+\-\s()]{7,20}$/'],
            'email' => ['nullable', 'email:rfc', 'max:190'],
            'question' => ['nullable', 'string', 'max:200'],
        ], [
            'phone.regex' => 'Please enter a valid phone number.',
        ]);

        $question = trim(strip_tags((string) ($data['question'] ?? '')));
        $message = '[Chatbot] ' . ($question !== '' ? $question : 'Visitor asked our team to contact them.');

        $enquiry = Enquiry::create([
            'name' => $data['name'],
            'email' => $data['email'] ?? '',
            'phone' => $data['phone'],
            'message' => $message,
            'source' => 'contact',
            'status' => 'new',
            'ip_address' => $request->ip(),
        ]);

        $enquiry->notes()->create([
            'type' => 'note',
            'note' => 'Enquiry received through the website chatbot.',
        ]);

        $this->notifyTeam($enquiry);

        return response()->json(['ok' => true]);
    }

    /** Pick the FAQ whose keywords match the message best. */
    private function match(string $message): ?ChatbotFaq
    {
        $text = $this->normalize($message);

        if ($text === '') {
            return null;
        }

        $padded = ' ' . $text . ' ';
        $tokens = array_flip(explode(' ', $text));

        $best = null;
        $bestScore = 0;

        foreach (ChatbotFaq::active()->orderBy('sort_order')->orderBy('id')->get() as $faq) {
            $score = $this->normalize($faq->question) === $text ? 100 : 0;

            foreach ($faq->keywordList() as $keyword) {
                $keyword = $this->normalize($keyword);

                if ($keyword === '') {
                    continue;
                }

                if (str_contains($keyword, ' ')) {
                    if (str_contains($padded, ' ' . $keyword . ' ')) {
                        $score += 2 * (substr_count($keyword, ' ') + 1);
                    }
                } elseif (isset($tokens[$keyword]) || isset($tokens[$keyword . 's'])) {
                    $score += 2;
                }
            }

            // ">" keeps the earlier FAQ (lower order) when scores tie.
            if ($score > $bestScore) {
                $best = $faq;
                $bestScore = $score;
            }
        }

        return $best;
    }

    private function normalize(string $value): string
    {
        $value = mb_strtolower($value);
        $value = preg_replace('/[^\p{L}\p{N}\s]+/u', ' ', $value) ?? '';

        return trim(preg_replace('/\s+/u', ' ', $value) ?? '');
    }

    /** Keep a short, anonymous note of what the bot could not answer. */
    private function rememberUnanswered(string $message): void
    {
        $text = Str::limit($this->normalize(strip_tags($message)), 200, '');

        // Never store anything that looks like a phone number or email address.
        if (mb_strlen($text) < 3 || preg_match('/\d{7,}/', preg_replace('/\D+/', '', $message) ?? '') || str_contains($message, '@')) {
            return;
        }

        $item = ChatbotUnanswered::where('text', $text)->first();

        if (! $item) {
            if (ChatbotUnanswered::count() >= 500) {
                return; // a full list never grows further
            }

            $item = new ChatbotUnanswered(['text' => $text, 'times_asked' => 0]);
        }

        $item->times_asked++;
        $item->last_asked_at = now();
        $item->save();
    }

    /** Email the team AFTER the response is sent. A mail problem never breaks the chat. */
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
}
