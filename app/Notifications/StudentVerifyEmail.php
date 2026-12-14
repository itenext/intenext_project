<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
use Illuminate\Notifications\Messages\MailMessage;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\URL;

class StudentVerifyEmail extends VerifyEmail
{
    /** A signed link that expires in 60 minutes and points at the student verification page. */
    protected function verificationUrl($notifiable): string
    {
        return URL::temporarySignedRoute('student.verification.verify', Carbon::now()->addMinutes(60), [
            'id' => $notifiable->getKey(),
            'hash' => sha1($notifiable->getEmailForVerification()),
        ]);
    }

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Verify your email - Intenext Solutions')
            ->greeting('Hello!')
            ->line('Thank you for registering with Intenext Solutions. Please confirm your email address to activate your student account.')
            ->action('Verify email address', $url)
            ->line('This link is valid for 60 minutes. If it has expired, log in and request a new verification email.')
            ->line('If you did not create this account, you can safely ignore this email.')
            ->salutation('Intenext Solutions Pvt. Ltd., Patna');
    }
}
