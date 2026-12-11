<?php

namespace App\Notifications;

use Illuminate\Auth\Notifications\VerifyEmail;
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
}
