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
                'nama_lingkungan' => 'RT 05 / RW 02',
                'gambar_qris' => null,
                'tarif_per_meter_lebar' => 5000,
                'tarif_per_anggota' => 3000,
                'biaya_dasar' => 10000,
                'catatan_qris' => 'Pastikan nominal transfer sesuai dengan total tagihan dan simpan bukti transaksi.',
            ]
        );
    }
}
