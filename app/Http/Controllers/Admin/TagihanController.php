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

        $tagihans = $query->latest('id')->paginate(20)->withQueryString();
        $pengaturan = Pengaturan::getSettings();

        // Ringkasan periode yang dipilih
        $totalNominal = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->sum('total_tagihan');
        $totalLunas = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->where('status', 'lunas')->sum('total_tagihan');
        $totalPemakaianM3 = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->sum('jumlah_pemakaian');
        $countBelumLunas = Tagihan::where('bulan', $bulan)->where('tahun', $tahun)->whereIn('status', ['belum_bayar', 'ditolak'])->count();

        return view('admin.tagihan.index', compact(
            'tagihans',
            'bulan',
            'tahun',
            'pengaturan',
            'totalNominal',
            'totalLunas',
            'totalPemakaianM3',
            'countBelumLunas'
        ));
    }

    /**
     * Generate tagihan air massal untuk seluruh warga aktif pada bulan & tahun tertentu.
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
        $tarifPerM3 = $pengaturan->tarif_per_m3 ?? 1000;

        // Ambil semua warga aktif
        $wargas = User::where('role', 'masyarakat')
            ->where('status_akun', 'aktif')
            ->get();

        if ($wargas->isEmpty()) {
            return back()->with('error', 'Tidak ada data warga dengan status aktif.');
        }

        $berhasil = 0;
        $dilewati = 0;

        DB::transaction(function () use ($wargas, $bulan, $tahun, $tarifPerM3, &$berhasil, &$dilewati) {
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

                // Cari tagihan periode sebelumnya untuk mengambil meteran akhir sebagai meteran awal bulan ini
                $tagihanSebelumnya = Tagihan::where('user_id', $warga->id)
                    ->where(function ($q) use ($bulan, $tahun) {
                        $q->where('tahun', '<', $tahun)
                            ->orWhere(function ($q2) use ($bulan, $tahun) {
                                $q2->where('tahun', $tahun)->where('bulan', '<', $bulan);
                            });
                    })
                    ->orderBy('tahun', 'desc')
                    ->orderBy('bulan', 'desc')
                    ->first();

                $meterAwal = $tagihanSebelumnya ? (float) $tagihanSebelumnya->meter_akhir : 0;
                $meterAkhir = $meterAwal; // Awalnya sama (pemakaian 0) sebelum dicatat meter akhir oleh petugas
                $pemakaian = 0;
                $total = $pemakaian * $tarifPerM3;

                Tagihan::create([
                    'user_id' => $warga->id,
                    'bulan' => $bulan,
                    'tahun' => $tahun,
                    'meter_awal' => $meterAwal,
                    'meter_akhir' => $meterAkhir,
                    'jumlah_pemakaian' => $pemakaian,
                    'tarif_per_m3' => $tarifPerM3,
                    'lebar_rumah' => 0,
                    'tarif_per_meter_lebar' => 0,
                    'jumlah_anggota_keluarga' => 0,
                    'tarif_per_anggota' => 0,
                    'biaya_dasar' => 0,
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

        return back()->with('success', "Generate tagihan air periode {$namaBulan} {$tahun} selesai! {$berhasil} tagihan warga dibuat (meter awal otomatis diambil dari bulan lalu), {$dilewati} dilewati karena sudah ada.");
    }

    /**
     * Input atau perbarui angka meteran air warga (meter awal, meter akhir).
     */
    public function updateMeteran(Request $request, Tagihan $tagihan): RedirectResponse
    {
        $validated = $request->validate([
            'meter_awal' => ['required', 'numeric', 'min:0'],
            'meter_akhir' => ['required', 'numeric', 'min:0'],
        ], [
            'meter_awal.required' => 'Angka meteran bulan lalu wajib diisi.',
            'meter_akhir.required' => 'Angka meteran bulan ini wajib diisi.',
        ]);

        $meterAwal = (float) $validated['meter_awal'];
        $meterAkhir = (float) $validated['meter_akhir'];

        if ($meterAkhir < $meterAwal) {
            return back()->with('error', "Meteran bulan ini ({$meterAkhir} m³) tidak boleh lebih kecil dari meteran bulan lalu ({$meterAwal} m³).");
        }

        $pemakaian = max(0, $meterAkhir - $meterAwal);
        $tarif = (float) ($tagihan->tarif_per_m3 ?: Pengaturan::getSettings()->tarif_per_m3);
        $total = $pemakaian * $tarif;

        $tagihan->update([
            'meter_awal' => $meterAwal,
            'meter_akhir' => $meterAkhir,
            'jumlah_pemakaian' => $pemakaian,
            'tarif_per_m3' => $tarif,
            'total_tagihan' => $total,
        ]);

        return back()->with('success', "Meteran air {$tagihan->user->name} berhasil disimpan! Pemakaian: {$pemakaian} m³ × Rp".number_format($tarif, 0, ',', '.').' = Rp'.number_format($total, 0, ',', '.'));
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
     * Cetak atau unduh Laporan Pembayaran Tagihan Air ke format PDF via DomPDF.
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
        $totalPemakaianM3 = $tagihans->sum('jumlah_pemakaian');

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
            'totalBelumLunas',
            'totalPemakaianM3'
        ))->setPaper('a4', 'portrait');

        return $pdf->download("Laporan_Tagihan_Air_{$namaBulan}_{$tahun}.pdf");
    }
}
