<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['name', 'email', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    /**
     * Determine if the user has the admin role.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Determine if the user acts as a lecturer (dosen).
     */
    public function isDosen(): bool
    {
        return $this->jabatan === 'dosen';
    }

    /**
     * Determine if the user acts as a student (mahasiswa).
     */
    public function isMahasiswa(): bool
    {
        return $this->jabatan === 'mahasiswa';
    }

    /**
     * Human readable label for the user's role or position.
     */
    public function roleLabel(): string
    {
        return match (true) {
            $this->isDosen() => 'Dosen',
            $this->isMahasiswa() => 'Mahasiswa',
            $this->isAdmin() => 'Administrator',
            default => 'Mahasiswa',
        };
    }

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }
}
