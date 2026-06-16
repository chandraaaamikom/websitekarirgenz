<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class User extends Authenticatable
{
    use HasFactory;

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function company()
    {
        return $this->hasOne(Company::class);
    }

    public function applicant()
    {
        return $this->hasOne(Applicant::class);
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function isCompany(): bool
    {
        return $this->role === 'company';
    }

    public function isApplicant(): bool
    {
        return $this->role === 'applicant';
    }

    public function appNotifications()
    {
    return $this->hasMany(\App\Models\AppNotification::class);
    }

    public function unreadAppNotifications()
    {
    return $this->hasMany(\App\Models\AppNotification::class)->whereNull('read_at');
    }
}