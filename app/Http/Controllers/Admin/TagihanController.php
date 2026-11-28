<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use App\Models\User;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class TagihanController extends Controller
{
    /**
     * Tampilkan daftar tagihan dengan filter bulan, tahun, status, dan pencarian.
     */
    public function index(Request $request): View
    {
        $bulan = (int) ($request->get('bulan', now()->month));
        $tahun = (int) ($request->get('tahun', now()->year));

        $query = Tagihan::with('user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->whereHas('user', function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('blok_rumah', 'like', "%{$search}%")
                    ->orWhere('no_hp', 'like', "%{$search}%");
            });
        }

        $tagihans = $query->latest()->paginate(15)->withQueryString();
        $pengaturan = Pengaturan::getSettings();

        // Ringkasan periode yang dipilih
        $totalNominal = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->sum('total_tagihan');
        $totalLunas = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas')->sum('total_tagihan');
        $countBelumLunas = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->whereIn('status', ['belum_bayar', 'ditolak'])->count();

        return view('admin.tagihan.index', compact(
            'tagihans',
            'bulan',
            'tahun',
            'pengaturan',
            'totalNominal',
            'totalLunas',
            'countBelumLunas'
        ));
    }

    /**
     * Generate tagihan massal untuk seluruh warga aktif pada bulan & tahun tertentu.
     */
    public function generateMassal(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bulan' => ['required', 'integer', 'between:1,12'],
            'tahun' => ['required', 'integer', 'min:2020', 'max:2099'],
        ], [
            'bulan.required' => 'Pilih bulan tagihan.',
            'tahun.required' => 'Pilih tahun tagihan.',
        ]);

        $bulan = (int) $validated['bulan'];
        $tahun = (int) $validated['tahun'];
        $pengaturan = Pengaturan::getSettings();

        // Ambil semua warga aktif
        $wargas = User::where('role', 'masyarakat')
            ->where('status_akun', 'aktif')
            ->get();

        if ($wargas->isEmpty()) {
            return back()->with('error', 'Tidak ada data warga dengan status aktif.');
        }

        $berhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($wargas, $bulan, $tahun, $pengaturan, &$berhasil, &$dilewati) {
            foreach ($wargas as $warga) {
                // Cegah duplikasi tagihan pada periode yang sama
                $sudahAda = Tagihan::where('user_id', $warga->id)
                    ->where('bulan', $bulan)
                    ->where('tahun', $tahun)
                    ->exists();

                if ($sudahAda) {
                    $dilewati++;

                    continue;
                }

                // Hitung total: (lebar_rumah * tarif_lebar) + (anggota * tarif_anggota) + biaya_dasar
                $total = ($warga->lebar_rumah * $pengaturan->tarif_per_meter_lebar)
                    + ($warga->jumlah_anggota_keluarga * $pengaturan->tarif_per_anggota)
                    + $pengaturan->biaya_dasar;

                Tagihan::create([
                    'user_id' => $warga->id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'lebar_rumah' => $warga->lebar_rumah,
                    'tarif_per_meter_lebar' => $pengaturan->tarif_per_meter_lebar,
                    'jumlah_anggota_keluarga' => $warga->jumlah_anggota_keluarga,
                    'tarif_per_anggota' => $pengaturan->tarif_per_anggota,
                    'biaya_dasar' => $pengaturan->biaya_dasar,
                    'total_tagihan' => $total,
                    'status' => 'belum_bayar',
                ]);

                $berhasil++;
            }
        });

        $namaBulan = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ][$bulan] ?? $bulan;

        return back()->with('success', "Generate tagihan periode {$namaBulan} {$tahun} selesai! {$berhasil} tagihan baru dibuat, {$dilewati} dilewati karena sudah ada sebelumnya.");
    }

    /**
     * Tampilkan daftar tagihan warga yang sedang menunggu verifikasi bukti pembayaran QRIS.
     */
    public function verifikasiList(): View
    {
        $tagihans = Tagihan::with('user')
            ->where('status', 'menunggu_verifikasi')
            ->latest('updated_at')
            ->paginate(15);

        return view('admin.tagihan.verifikasi', compact('tagihans'));
    }

    /**
     * Setujui pembayaran tagihan warga (ubah status ke Lunas).
     */
    public function setujui(Tagihan $tagihan): RedirectResponse
    {
        $tagihan->update([
            'status' => 'lunas',
            'tanggal_bayar' => now(),
            'catatan_admin' => 'Pembayaran via QRIS telah diverifikasi dan disetujui oleh pengurus RT/RW.',
        ]);

        return back()->with('success', "Pembayaran tagihan {$tagihan->user->name} periode {$tagihan->periode} berhasil disetujui (Lunas).");
    }

    /**
     * Tolak pembayaran tagihan warga (misal bukti transfer tidak valid/nominal kurang).
     */
    public function tolak(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $request->validate([
            'catatan_admin' => ['required', 'string', 'max:500'],
        ], [
            'catatan_admin.required' => 'Alasan penolakan wajib diisi agar warga mengetahui kendala pembayarannya.',
        ]);

        $tagihan->update([
            'status' => 'ditolak',
            'catatan_admin' => $request->catatan_admin,
        ]);

        return back()->with('info', "Pembayaran tagihan {$tagihan->user->name} ditolak dengan alasan: {$request->catatan_admin}");
    }

    /**
     * Pembayaran Tunai langsung via Pengurus/Bendahara RT/RW (khusus lansia / cash).
     */
    public function bayarTunai(Tagihan $tagihan): RedirectResponse
    {
        $tagihan->update([
            'status' => 'lunas',
            'metode_bayar' => 'tunai_admin',
            'tanggal_bayar' => now(),
            'catatan_admin' => 'Dibayar tunai langsung via pengurus/bendahara RT/RW.',
        ]);

        return back()->with('success', "Tagihan {$tagihan->user->name} periode {$tagihan->periode} berhasil ditandai LUNAS (Pembayaran Tunai).");
    }

    /**
     * Cetak atau unduh Laporan Pembayaran Tagihan ke format PDF via DomPDF.
     */
    public function exportPdf(Request $request): Response
    {
        $bulan = (int) ($request->get('bulan', now()->month));
        $tahun = (int) ($request->get('tahun', now()->year));

        $query = Tagihan::with('user')
            ->where('bulan', $bulan)
            ->where('tahun', $tahun);

        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $tagihans = $query->orderBy('status', 'desc')->get();
        $pengaturan = Pengaturan::getSettings();

        $totalNominal = $tagihans->sum('total_tagihan');
        $totalLunas = $tagihans->where('status', 'lunas')->sum('total_tagihan');
        $totalBelumLunas = $tagihans->where('status', '!=', 'lunas')->sum('total_tagihan');

        $bulanNames = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];
        $namaBulan = $bulanNames[$bulan] ?? $bulan;

        $pdf = Pdf::loadView('admin.laporan.pdf', compact(
            'tagihans',
            'bulan',
            'tahun',
            'namaBulan',
            'pengaturan',
            'totalNominal',
            'totalLunas',
            'totalBelumLunas'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan_Retribusi_{$namaBulan}_{$tahun}.pdf");
    }
}
