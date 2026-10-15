<?php

namespace App\Models;

use Illuminate\Contracts\Auth\CanResetPassword;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable implements CanResetPassword
{
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'foto',
        'name',
        'username', 
        'email',
        'password',
        'role',     
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * (Hanya satu properti $casts atau method casts() yang boleh ada)
     */
    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
        'settings' => 'json',
    ];

    /**
     * Memeriksa apakah user memiliki peran Administrator.
     */
    public function isAdmin(): bool
    {
        return strtolower((string)$this->role) === 'admin';
    }

    /**
     * Memeriksa apakah akun ini merupakan akun Administrator utama yang dilindungi.
     */
    public function isProtectedAccount(): bool
    {
        return strtolower((string)$this->role) === 'admin' 
            || $this->email === 'admin@example.com' 
            || $this->username === 'admin';
    }
}