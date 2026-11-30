<?php

namespace App\Models;

use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Attributes\Hidden;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

#[Fillable([
    'name',
    'email',
    'password',
    'role',
    'telepon',
    'alamat_pengiriman',
    'kota',
    'provinsi',
    'kode_pos',
])]
#[Hidden(['password', 'remember_token'])]
class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasFactory, Notifiable;

    public const ROLE_ADMIN = 'admin';

    public const ROLE_PEMBELI = 'pembeli';

    public const ROLE_KURIR = 'kurir';

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    public function isAdmin(): bool
    {
        return $this->role === self::ROLE_ADMIN;
    }

    public function isPembeli(): bool
    {
        return $this->role === self::ROLE_PEMBELI;
    }

    public function isKurir(): bool
    {
        return $this->role === self::ROLE_KURIR;
    }

    public function punyaAlamatLengkap(): bool
    {
        return filled($this->alamat_pengiriman)
            && filled($this->kota)
            && filled($this->provinsi)
            && filled($this->kode_pos);
    }
}
