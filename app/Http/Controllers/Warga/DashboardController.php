<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class DashboardController extends Controller
{
    /**
     * Tampilkan dashboard utama warga: tagihan aktif yang perlu dibayar dan riwayat pelunasan.
     */
    public function index(): View
    {
        $user = Auth::user();

        // Tagihan yang membutuhkan tindakan (belum bayar, menunggu verifikasi, atau ditolak)
        $tagihansAktif = Tagihan::where('user_id', $user->id)
            ->whereIn('status', ['belum_bayar', 'menunggu_verifikasi', 'ditolak'])
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->get();

        // Riwayat tagihan yang sudah lunas
        $tagihansLunas = Tagihan::where('user_id', $user->id)
            ->where('status', 'lunas')
            ->orderBy('tahun', 'desc')
            ->orderBy('bulan', 'desc')
            ->take(8)
            ->get();

        $pengaturan = Pengaturan::getSettings();

        $totalTunggakan = $tagihansAktif->where('status', '!=', 'menunggu_verifikasi')->sum('total_tagihan');

        return view('warga.dashboard', compact(
            'user',
            'tagihansAktif',
            'tagihansLunas',
            'pengaturan',
            'totalTunggakan'
        ));
    }
}
