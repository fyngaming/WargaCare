<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pengaturan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'pengaturans';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'nama_lingkungan',
        'tarif_per_m3',
        'gambar_qris',
        'tarif_per_meter_lebar',
        'tarif_per_anggota',
        'biaya_dasar',
        'catatan_qris',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'tarif_per_m3' => 'decimal:2',
            'tarif_per_meter_lebar' => 'decimal:2',
            'tarif_per_anggota' => 'decimal:2',
            'biaya_dasar' => 'decimal:2',
        ];
    }

    /**
     * Helper Singleton untuk mengambil konfigurasi aktif sistem.
     */
    public static function getSettings(): self
    {
        return self::firstOrCreate(
            ['id' => 1],
            [
                'nama_lingkungan' => 'RT 05 / RW 02 - Kelurahan Sejahtera',
                'tarif_per_m3' => 1000,
                'gambar_qris' => null,
                'tarif_per_meter_lebar' => 0,
                'tarif_per_anggota' => 0,
                'biaya_dasar' => 0,
                'catatan_qris' => 'Silakan scan QRIS di atas via m-Banking atau e-Wallet (BCA, Mandiri, BRI, GoPay, OVO, Dana). Cantumkan nama dan blok rumah pada berita transfer.',
            ]
        );
    }
}
