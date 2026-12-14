<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Notifications\Messages\MailMessage;

class StudentResetPassword extends ResetPassword
{
    /** Points the emailed link at the student reset page, not the admin one. */
    protected function resetUrl($notifiable): string
    {
        return url(route('student.password.reset', [
            'token' => $this->token,
            'email' => $notifiable->getEmailForPasswordReset(),
        ], false));
    }

    protected function buildMailMessage($url): MailMessage
    {
        return (new MailMessage)
            ->subject('Reset your password - Intenext Solutions')
            ->greeting('Hello!')
            ->line('We received a request to reset the password of your student account.')
            ->action('Reset password', $url)
            ->line('This link will expire after a limited time and can be used only once.')
            ->line('If you did not request a password reset, no action is needed.')
            ->salutation('Intenext Solutions Pvt. Ltd., Patna');
    }
}
