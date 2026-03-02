<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Jetstream\HasProfilePhoto;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Permission\Traits\HasRoles;

class User extends Authenticatable
{
    use HasApiTokens, HasProfilePhoto, Notifiable, HasRoles;

    protected $fillable = [
        'name', 
        'email', 
        'password',
    ];

    protected $hidden = [
        'password', 'remember_token',
    ];

    protected $casts = [
        'email_verified_at' => 'datetime',
        'password' => 'hashed',
    ];

    public function dentiste()
    {
        return $this->hasOne(Dentiste::class);
    }

    public function isDentiste(): bool   { return $this->hasRole('dentiste'); }
    public function isAdmin(): bool      { return $this->hasRole('admin'); }
    public function isSecretaire(): bool { return $this->hasRole('secretaire'); }
}