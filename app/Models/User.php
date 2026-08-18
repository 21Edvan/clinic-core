<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';
    public const ROLE_PROFESSIONAL = 'professional';
    public const ROLE_ASSISTANT = 'assistant';

    protected $fillable = [
        'name',
        'email',
        'password',
        'role',
        'active',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'active' => 'boolean',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isProfessional(): bool
    {
        return $this->role === self::ROLE_PROFESSIONAL;
    }

    public function isAssistant(): bool
    {
        return $this->role === self::ROLE_ASSISTANT;
    }

    public function professionalAppointments(): HasMany
    {
        return $this->hasMany(
            Appointment::class,
            'professional_id'
        );
    }

    public function createdAppointments(): HasMany
    {
        return $this->hasMany(
            Appointment::class,
            'created_by'
        );
    }

    public function initials(): string
    {
        return Str::of($this->name)
            ->trim()
            ->explode(' ')
            ->filter()
            ->take(2)
            ->map(
                fn ($word) =>
                    Str::upper(Str::substr($word, 0, 1))
            )
            ->implode('');
    }

    public function consultations(): HasMany
    {
        return $this->hasMany(
            Consultation::class,
            'professional_id'
        );
    }
}