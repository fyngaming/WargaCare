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

        // 2. Data Pengaturan Tarif Air & QRIS RT/RW
        $pengaturan = Pengaturan::updateOrCreate(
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

        // 3. Akun Sampel Warga Aktif
        $budi = User::updateOrCreate(
            ['no_hp' => '081211112222'],
            [
                'name' => 'Bpk. Budi Santoso',
                'password' => Hash::make('password'),
                'role' => 'masyarakat',
                'blok_rumah' => 'Blok A1 No. 05',
                'lebar_rumah' => 0,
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
                'lebar_rumah' => 0,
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
                'lebar_rumah' => 0,
                'jumlah_anggota_keluarga' => 5,
                'status_akun' => 'pending',
                'must_change_password' => false,
            ]
        );

        // 5. Sampel Tagihan Air untuk Bpk. Budi Santoso (Belum Bayar)
        // Bulan lalu: 120 m3, Bulan ini: 135 m3 -> Pemakaian: 15 m3 -> Total: Rp15.000
        $meterAwalBudi = 120.00;
        $meterAkhirBudi = 135.00;
        $pemakaianBudi = $meterAkhirBudi - $meterAwalBudi;
        $tarifBudi = $pengaturan->tarif_per_m3 ?? 1000;
        $totalBudi = $pemakaianBudi * $tarifBudi;

        Tagihan::updateOrCreate(
            [
                'user_id' => $budi->id,
                'bulan' => now()->month,
                'tahun' => now()->year,
            ],
            [
                'meter_awal' => $meterAwalBudi,
                'meter_akhir' => $meterAkhirBudi,
                'jumlah_pemakaian' => $pemakaianBudi,
                'tarif_per_m3' => $tarifBudi,
                'lebar_rumah' => 0,
                'tarif_per_meter_lebar' => 0,
                'jumlah_anggota_keluarga' => 0,
                'tarif_per_anggota' => 0,
                'biaya_dasar' => 0,
                'total_tagihan' => $totalBudi,
                'status' => 'belum_bayar',
            ]
        );

        // 6. Sampel Tagihan Air untuk Ibu Siti Aminah (Lunas)
        // Bulan lalu: 80 m3, Bulan ini: 98 m3 -> Pemakaian: 18 m3 -> Total: Rp18.000
        $meterAwalSiti = 80.00;
        $meterAkhirSiti = 98.00;
        $pemakaianSiti = $meterAkhirSiti - $meterAwalSiti;
        $tarifSiti = $pengaturan->tarif_per_m3 ?? 1000;
        $totalSiti = $pemakaianSiti * $tarifSiti;

        Tagihan::updateOrCreate(
            [
                'user_id' => $siti->id,
                'bulan' => now()->month,
                'tahun' => now()->year,
            ],
            [
                'meter_awal' => $meterAwalSiti,
                'meter_akhir' => $meterAkhirSiti,
                'jumlah_pemakaian' => $pemakaianSiti,
                'tarif_per_m3' => $tarifSiti,
                'lebar_rumah' => 0,
                'tarif_per_meter_lebar' => 0,
                'jumlah_anggota_keluarga' => 0,
                'tarif_per_anggota' => 0,
                'biaya_dasar' => 0,
                'total_tagihan' => $totalSiti,
                'status' => 'lunas',
                'metode_bayar' => 'qris',
                'tanggal_bayar' => now()->subDays(2),
            ]
        );
    }
}
