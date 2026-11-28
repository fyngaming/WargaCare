<?php

namespace App\Imports;

use App\Models\User;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Hash;
use Maatwebsite\Excel\Concerns\ToCollection;
use Maatwebsite\Excel\Concerns\WithHeadingRow;

class WargaImport implements ToCollection, WithHeadingRow
{
    /**
     * Jumlah baris yang berhasil diimport.
     */
    public int $importedCount = 0;

    /**
     * Proses data baris demi baris dari file Excel.
     */
    public function collection(Collection $rows): void
    {
        foreach ($rows as $row) {
            // Pastikan baris tidak kosong
            if (empty($row['nama']) || empty($row['no_hp'])) {
                continue;
            }

            // Normalisasi nomor HP (hanya angka)
            $cleanHp = preg_replace('/[^0-9]/', '', (string) $row['no_hp']);
            if (empty($cleanHp)) {
                continue;
            }

            // Jika nomor HP diawali '62', tetap simpan format standar
            // Ambil 6 digit terakhir nomor HP sebagai password default
            $defaultPassword = strlen($cleanHp) >= 6 ? substr($cleanHp, -6) : '123456';

            User::updateOrCreate(
                ['no_hp' => $cleanHp],
                [
                    'name' => trim($row['nama']),
                    'password' => Hash::make($defaultPassword),
                    'role' => 'masyarakat',
                    'blok_rumah' => trim($row['blok_rumah'] ?? '-'),
                    'lebar_rumah' => (float) ($row['lebar_rumah'] ?? 0),
                    'jumlah_anggota_keluarga' => (int) ($row['jumlah_anggota_keluarga'] ?? 1),
                    'status_akun' => 'aktif',
                    'must_change_password' => true, // Wajib ganti password awal
                ]
            );

            $this->importedCount++;
        }
    }
}
