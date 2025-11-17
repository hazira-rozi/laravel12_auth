<?php

namespace App\Models;

use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    // jika Anda memakai guarded, pastikan role/name/email/password bisa mass assign
    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
    ];

    // jika Anda menggunakan hidden fields
    protected $hidden = [
        'password',
        'remember_token',
    ];

    // cast jika perlu
    protected $casts = [
        'email_verified_at' => 'datetime',
    ];
}
