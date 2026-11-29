<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tagihan extends Model
{
    use HasFactory;

    /**
     * The table associated with the model.
     *
     * @var string
     */
    protected $table = 'tagihans';

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'user_id',
        'bulan',
        'tahun',
        'meter_awal',
        'meter_akhir',
        'jumlah_pemakaian',
        'tarif_per_m3',
        'lebar_rumah',
        'tarif_per_meter_lebar',
        'jumlah_anggota_keluarga',
        'tarif_per_anggota',
        'biaya_dasar',
        'total_tagihan',
        'status',
        'bukti_bayar',
        'catatan_admin',
        'metode_bayar',
        'tanggal_bayar',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'bulan' => 'integer',
            'tahun' => 'integer',
            'meter_awal' => 'decimal:2',
            'meter_akhir' => 'decimal:2',
            'jumlah_pemakaian' => 'decimal:2',
            'tarif_per_m3' => 'decimal:2',
            'lebar_rumah' => 'decimal:2',
            'tarif_per_meter_lebar' => 'decimal:2',
            'jumlah_anggota_keluarga' => 'integer',
            'tarif_per_anggota' => 'decimal:2',
            'biaya_dasar' => 'decimal:2',
            'total_tagihan' => 'decimal:2',
            'tanggal_bayar' => 'datetime',
        ];
    }

    /**
     * Relasi ke warga pemilik tagihan.
     */
    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    /**
     * Cek status tagihan.
     */
    public function isLunas(): bool
    {
        return $this->status === 'lunas';
    }

    public function isMenungguVerifikasi(): bool
    {
        return $this->status === 'menunggu_verifikasi';
    }

    public function isBelumBayar(): bool
    {
        return $this->status === 'belum_bayar';
    }

    public function isDitolak(): bool
    {
        return $this->status === 'ditolak';
    }

    /**
     * Teks rincian hitungan pemakaian air.
     */
    public function getHitunganAirAttribute(): string
    {
        return $this->jumlah_pemakaian.' m³ × Rp'.number_format($this->tarif_per_m3, 0, ',', '.');
    }

    /**
     * Accessor nama bulan Bahasa Indonesia.
     */
    public function getNamaBulanAttribute(): string
    {
        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        return $bulanNames[$this->bulan] ?? (string) $this->bulan;
    }

    /**
     * Accessor teks periode (e.g. "November 2026").
     */
    public function getPeriodeAttribute(): string
    {
        return $this->nama_bulan.' '.$this->tahun;
    }
}
