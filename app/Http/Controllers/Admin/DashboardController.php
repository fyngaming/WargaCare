<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan ringkasan statistik dan data transaksi terbaru untuk Admin.
     */
    public function index(): View
    {
        $totalWargaAktif = User::where('role', 'masyarakat')->where('status_akun', 'aktif')->count();
        $wargaPending = User::where('role', 'masyarakat')->where('status_akun', 'pending')->count();
        $tagihanMenungguVerifikasi = Tagihan::where('status', 'menunggu_verifikasi')->count();
        $totalTagihanBelumLunas = Tagihan::whereIn('status', ['belum_bayar', 'ditolak'])->count();

        // Pendapatan bulan berjalan (lunas)
        $bulanSekarang = now()->month;
        $tahunSekarang = now()->year;
        $pendapatanBulanIni = Tagihan::where('status', 'lunas')
            ->where('bulan', $bulanSekarang)
            ->where('tahun', $tahunSekarang)
            ->sum('total_tagihan');

        // Tagihan terbaru untuk tabel overview
        $tagihanTerbaru = Tagihan::with('user')
            ->latest()
            ->take(8)
            ->get();

        $pengaturan = Pengaturan::getSettings();

        return view('admin.dashboard', compact(
            'totalWargaAktif',
            'wargaPending',
            'tagihanMenungguVerifikasi',
            'totalTagihanBelumLunas',
            'pendapatanBulanIni',
            'tagihanTerbaru',
            'pengaturan'
        ));
    }
}
