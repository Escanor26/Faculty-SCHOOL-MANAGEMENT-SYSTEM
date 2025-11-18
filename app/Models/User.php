<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\SoftDeletes; 
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    use HasFactory, Notifiable, SoftDeletes,HasApiTokens; 

    protected $fillable = [
        'employeeID',
        'name',
        'email',
        'contact',
        'gender',
        'image',
        'role',
        'department',
        'specialization',
        'position',
        'status',
        'password',
        'two_factor_code',
        'two_factor_expires_at',
        'two_factor_last_attempt_at',
    ];

    protected $hidden = [
        'password',
        'remember_token',
        'two_factor_code',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'two_factor_expires_at' => 'datetime',
        'two_factor_last_attempt_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function regenerateTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = rand(100000, 999999);
        $this->two_factor_expires_at = now()->addMinutes(10);
        $this->save();
    }

    public function clearTwoFactorCode(): void
    {
        $this->timestamps = false;
        $this->two_factor_code = null;
        $this->two_factor_expires_at = null;
        $this->save();
    }

    public function schedules()
    {
        return $this->hasMany(Schedule::class);
    }
}
