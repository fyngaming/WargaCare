<?php

namespace Database\Seeders;

use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Akun Utama Pengurus RT/RW (Admin)
        User::updateOrCreate(
            ['no_hp' => '081234567890'],
            [
                'name' => 'Pengurus RT/RW 05',
                'password' => Hash::make('admin123'),
                'role' => 'admin',
                'blok_rumah' => null,
                'lebar_rumah' => 0,
                'jumlah_anggota_keluarga' => 1,
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]
        );

        // 2. Data Pengaturan Tarif Retribusi & QRIS RT/RW
        $pengaturan = Pengaturan::updateOrCreate(
            ['id' => 1],
            [
                'nama_lingkungan' => 'RT 05 / RW 02 - Kelurahan Sejahtera',
                'gambar_qris' => null,
                'tarif_per_meter_lebar' => 5000,
                'tarif_per_anggota' => 3000,
                'biaya_dasar' => 10000,
                'catatan_qris' => 'Silakan scan QRIS di atas via m-Banking atau e-Wallet (BCA, Mandiri, BRI, GoPay, OVO, Dana). Cantumkan nama dan blok rumah pada berita transfer.',
            ]
        );

        // 3. Akun Sampel Warga Aktif
        $budi = User::updateOrCreate(
            ['no_hp' => '081211112222'],
            [
                'name' => 'Bpk. Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'masyarakat',
                'blok_rumah' => 'Blok A1 No. 05',
                'lebar_rumah' => 7.00,
                'jumlah_anggota_keluarga' => 4,
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]
        );

        $siti = User::updateOrCreate(
            ['no_hp' => '081233334444'],
            [
                'name' => 'Ibu Siti Aminah',
                'password' => Hash::make('password'),
                'role' => 'masyarakat',
                'blok_rumah' => 'Blok B2 No. 12',
                'lebar_rumah' => 6.00,
                'jumlah_anggota_keluarga' => 3,
                'status_akun' => 'aktif',
                'must_change_password' => false,
            ]
        );

        // 4. Akun Sampel Warga Pendaftaran Mandiri (Pending Approval)
        User::updateOrCreate(
            ['no_hp' => '081255556666'],
            [
                'name' => 'Bpk. Hendra Gunawan',
                'password' => Hash::make('password'),
                'role' => 'masyarakat',
                'blok_rumah' => 'Blok C3 No. 08',
                'lebar_rumah' => 8.00,
                'jumlah_anggota_keluarga' => 5,
                'status_akun' => 'pending',
                'must_change_password' => false,
            ]
        );

        // 5. Sampel Tagihan untuk Bpk. Budi Santoso (Belum Bayar)
        $totalBudi = ($budi->lebar_rumah * $pengaturan->tarif_per_meter_lebar)
            + ($budi->jumlah_anggota_keluarga * $pengaturan->tarif_per_anggota)
            + $pengaturan->biaya_dasar;

        Tagihan::updateOrCreate(
            [
                'user_id' => $budi->id,
                'bulan' => now()->month,
                'tahun' => now()->year,
            ],
            [
                'lebar_rumah' => $budi->lebar_rumah,
                'tarif_per_meter_lebar' => $pengaturan->tarif_per_meter_lebar,
                'jumlah_anggota_keluarga' => $budi->jumlah_anggota_keluarga,
                'tarif_per_anggota' => $pengaturan->tarif_per_anggota,
                'biaya_dasar' => $pengaturan->biaya_dasar,
                'total_tagihan' => $totalBudi,
                'status' => 'belum_bayar',
            ]
        );

        // 6. Sampel Tagihan untuk Ibu Siti Aminah (Lunas)
        $totalSiti = ($siti->lebar_rumah * $pengaturan->tarif_per_meter_lebar)
            + ($siti->jumlah_anggota_keluarga * $pengaturan->tarif_per_anggota)
            + $pengaturan->biaya_dasar;

        Tagihan::updateOrCreate(
            [
                'user_id' => $siti->id,
                'bulan' => now()->month,
                'tahun' => now()->year,
            ],
            [
                'lebar_rumah' => $siti->lebar_rumah,
                'tarif_per_meter_lebar' => $pengaturan->tarif_per_meter_lebar,
                'jumlah_anggota_keluarga' => $siti->jumlah_anggota_keluarga,
                'tarif_per_anggota' => $pengaturan->tarif_per_anggota,
                'biaya_dasar' => $pengaturan->biaya_dasar,
                'total_tagihan' => $totalSiti,
                'status' => 'lunas',
                'metode_bayar' => 'qris',
                'tanggal_bayar' => now()->subDays(2),
            ]
        );
    }
}
