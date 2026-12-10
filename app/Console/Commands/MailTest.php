<?php

namespace App\Console\Commands;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Mail;

class MailTest extends Command
{
    protected $signature = 'mail:test {to : Email address to send the test message to}';

    protected $description = 'Send a test email and show the active mail settings (the password is never printed).';

    public function handle(): int
    {
        $mailer = config('mail.default');
        $smtp = config('mail.mailers.smtp', []);

        $this->line('Mailer   : ' . $mailer);
        if ($mailer === 'smtp') {
            $this->line('Host     : ' . ($smtp['host'] ?? '-') . ':' . ($smtp['port'] ?? '-'));
            $this->line('Username : ' . ($smtp['username'] ?? '-'));
        }
        $this->line('From     : ' . config('mail.from.address'));

        try {
            Mail::raw('This is a test email from the Intenext website. If you can read it, email sending works.', function ($message) {
                $message->to($this->argument('to'))->subject('Intenext test email');
            });
        } catch (\Throwable $e) {
            $this->error('Sending failed: ' . $e->getMessage());

            return self::FAILURE;
        }

        $this->info($mailer === 'log'
            ? 'Mailer is "log": the email was written to storage/logs/laravel.log, not delivered.'
            : 'Email handed to the mail server. Check the inbox (and the spam folder).');

        return self::SUCCESS;
    }
}
