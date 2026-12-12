<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\ChatbotFaq;
use App\Models\ChatbotUnanswered;
use App\Support\Activity;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class ChatbotFaqController extends Controller
{
    public function index(): View
    {
        return view('admin.chatbot-faqs.index', [
            'faqs' => ChatbotFaq::orderBy('sort_order')->orderBy('id')->get(),
            'unanswered' => ChatbotUnanswered::orderByDesc('times_asked')
                ->orderByDesc('last_asked_at')->limit(30)->get(),
        ]);
    }

    public function create(Request $request): View
    {
        $faq = new ChatbotFaq([
            'question' => Str::limit(strip_tags((string) $request->query('question')), 200, ''),
            'sort_order' => (int) ChatbotFaq::max('sort_order') + 1,
            'is_active' => true,
        ]);

        return view('admin.chatbot-faqs.form', ['faq' => $faq]);
    }

    public function store(Request $request): RedirectResponse
    {
        $faq = ChatbotFaq::create($this->validated($request));

        Activity::log('chatbot_faq_created', "Created chatbot FAQ: {$faq->question}", $faq);

        return redirect()->route('admin.chatbot_faqs.edit', $faq)->with('success', 'FAQ created.');
    }

    public function edit(ChatbotFaq $faq): View
    {
        return view('admin.chatbot-faqs.form', ['faq' => $faq]);
    }

    public function update(Request $request, ChatbotFaq $faq): RedirectResponse
    {
        $faq->update($this->validated($request));

        Activity::log('chatbot_faq_updated', "Updated chatbot FAQ: {$faq->question}", $faq);

        return redirect()->route('admin.chatbot_faqs.edit', $faq)->with('success', 'FAQ saved.');
    }

    public function destroy(Request $request, ChatbotFaq $faq): RedirectResponse
    {
        abort_unless(in_array($request->user()->role, ['super_admin', 'admin'], true), 403);

        $question = $faq->question;
        $faq->delete();

        Activity::log('chatbot_faq_deleted', "Deleted chatbot FAQ: {$question}");

        return redirect()->route('admin.chatbot_faqs.index')->with('success', 'FAQ deleted.');
    }

    /** Remove one entry from the "questions the bot could not answer" list. */
    public function dismissUnanswered(ChatbotUnanswered $item): RedirectResponse
    {
        $item->delete();

        return redirect()->route('admin.chatbot_faqs.index')->with('success', 'Removed from the list.');
    }

    private function validated(Request $request): array
    {
        $data = $request->validate([
            'question' => ['required', 'string', 'max:200'],
            'keywords' => ['required', 'string', 'max:1000'],
            'answer' => ['required', 'string', 'max:1500'],
            'link_label' => ['nullable', 'string', 'max:60', 'required_with:link_url'],
            'link_url' => ['nullable', 'string', 'max:255', 'regex:#^(/[^\s]*|https?://[^\s]+)$#i'],
            'sort_order' => ['nullable', 'integer', 'min:0', 'max:9999'],
        ], [
            'link_url.regex' => 'Use a page path like /courses or a full address starting with http:// or https://.',
            'link_label.required_with' => 'Add the button text for the link.',
        ]);

        $data['keywords'] = $this->cleanKeywords($data['keywords']);

        if ($data['keywords'] === '') {
            throw ValidationException::withMessages(['keywords' => 'Add at least one keyword.']);
        }

        if (blank($data['link_url'] ?? null)) {
            $data['link_url'] = null;
            $data['link_label'] = null;
        }

        $data['is_active'] = $request->boolean('is_active');
        $data['sort_order'] = (int) ($data['sort_order'] ?? 0);

        return $data;
    }

    /** "Fees, fee , KITNA" becomes "fees, fee, kitna". */
    private function cleanKeywords(string $raw): string
    {
        $parts = preg_split('/[,\n]+/', mb_strtolower($raw)) ?: [];
        $parts = array_map(fn($p) => trim(preg_replace('/\s+/', ' ', $p)), $parts);

        return implode(', ', array_values(array_unique(array_filter($parts))));
    }
}
