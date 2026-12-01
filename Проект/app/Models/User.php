<?php

namespace App\Models;

use Illuminate\Foundation\Auth\User as Authenticatable;

class User extends Authenticatable
{
    protected $fillable = [
        'role_id',
        'last_name',
        'first_name',
        'middle_name',
        'login',
        'phone',
        'email',
        'password',
    ];

    protected $hidden = ['password', 'remember_token'];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function role()
    {
        return $this->belongsTo(Role::class);
    }

    public function orders()
    {
        return $this->hasMany(Order::class);
    }

    public function hasRole(string $name): bool
    {
        return $this->role && $this->role->name === $name;
    }

    public function isStaff(): bool
    {
        return $this->hasRole('admin') || $this->hasRole('manager');
    }

    public function isAdmin(): bool
    {
        return $this->hasRole('admin');
    }

    public function fullName(): string
    {
        return trim($this->last_name.' '.$this->first_name.' '.$this->middle_name);
    }
}
