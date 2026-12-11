<?php

namespace App\Models;

use App\Notifications\StudentResetPassword;
use App\Notifications\StudentVerifyEmail;
use Illuminate\Contracts\Auth\MustVerifyEmail as MustVerifyEmailContract;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class Student extends Authenticatable implements MustVerifyEmailContract
{
    use Notifiable;

    protected $fillable = ['name', 'email', 'phone', 'password', 'is_active', 'last_login_at'];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'is_active' => 'boolean',
            'last_login_at' => 'datetime',
            'email_verified_at' => 'datetime',
        ];
    }

    public function enrollments(): HasMany
    {
        return $this->hasMany(Enrollment::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function sendPasswordResetNotification($token): void
    {
        $this->notify(new StudentResetPassword($token));
    }

    public function sendEmailVerificationNotification(): void
    {
        $this->notify(new StudentVerifyEmail());
    }
}
