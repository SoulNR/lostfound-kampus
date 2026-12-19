<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable(['nama', 'npm_nip', 'email', 'no_hp', 'foto_profil', 'role', 'password'])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    public function initials(): string
    {
        $parts = preg_split('/\s+/', trim($this->nama));
        if (!$parts || $parts[0] === '') {
            return 'U';
        }
        $first = mb_strtoupper(mb_substr($parts[0], 0, 1));
        $second = count($parts) > 1 ? mb_strtoupper(mb_substr(end($parts), 0, 1)) : '';
        return $first . $second;
    }

    public function avatarColor(): string
    {
        $palette = ['#066fd1', '#2fb344', '#435ebe', '#6b46c1', '#d97706', '#0d9488'];
        return $palette[$this->id % count($palette)];
    }

    public function barangTemuan(): HasMany
    {
        return $this->hasMany(BarangTemuan::class, 'id_pelapor');
    }

    public function klaim(): HasMany
    {
        return $this->hasMany(Klaim::class, 'id_pengklaim');
    }

    public function serahTerima(): HasMany
    {
        return $this->hasMany(SerahTerima::class, 'id_petugas');
    }
}
