<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\ResetPassword;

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
}
