<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'no_hp',
        'password',
        'role',
        'blok_rumah',
        'lebar_rumah',
        'jumlah_anggota_keluarga',
        'status_akun',
        'must_change_password',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'must_change_password' => 'boolean',
            'lebar_rumah' => 'decimal:2',
            'jumlah_anggota_keluarga' => 'integer',
        ];
    }

    /**
     * Relasi ke seluruh riwayat tagihan warga.
     */
    public function tagihans(): HasMany
    {
        return $this->hasMany(Tagihan::class);
    }

    /**
     * Cek apakah role user adalah admin.
     */
    public function isAdmin(): bool
    {
        return $this->role === 'admin';
    }

    /**
     * Cek apakah role user adalah masyarakat/warga.
     */
    public function isMasyarakat(): bool
    {
        return $this->role === 'masyarakat';
    }

    /**
     * Cek apakah akun aktif.
     */
    public function isAktif(): bool
    {
        return $this->status_akun === 'aktif';
    }

    /**
     * Cek apakah akun berstatus pending (menunggu verifikasi admin).
     */
    public function isPending(): bool
    {
        return $this->status_akun === 'pending';
    }

    /**
     * Cek apakah akun dinonaktifkan.
     */
    public function isNonaktif(): bool
    {
        return $this->status_akun === 'nonaktif';
    }
}
