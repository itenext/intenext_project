<?php

namespace App\Support;

use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class TeamMail
{
    /**
     * Plain-text alert to the team inbox (INTENEXT_NOTIFY_EMAIL).
     * It is sent AFTER the response, and a mail problem never breaks a form.
     */
    public static function send(string $subject, string $body, ?string $replyToEmail = null, ?string $replyToName = null): void
    {
        $to = config('intenext.notify_email');

        if (! $to) {
            return;
        }

        // Visitor-typed text is flattened to one line before it goes into mail headers.
        $subject = Str::limit(self::oneLine($subject), 150, '');
        $replyToName = $replyToName ? Str::limit(self::oneLine($replyToName), 60, '') : null;

        defer(function () use ($to, $subject, $body, $replyToEmail, $replyToName) {
            try {
                Mail::raw($body, function ($message) use ($to, $subject, $replyToEmail, $replyToName) {
                    $message->to($to)->subject($subject);

                    if ($replyToEmail) {
                        $message->replyTo($replyToEmail, $replyToName);
                    }
                });
            } catch (\Throwable $e) {
                report($e);
            }
        });
    }

    private static function oneLine(string $value): string
    {
        return trim(preg_replace('/\s+/', ' ', $value) ?? '');
    }
}
