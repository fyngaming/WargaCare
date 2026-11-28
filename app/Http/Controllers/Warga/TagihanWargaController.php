<?php

namespace App\Http\Controllers\Warga;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use App\Models\Tagihan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class TagihanWargaController extends Controller
{
    /**
     * Tampilkan detail tagihan dan instruksi pembayaran QRIS.
     */
    public function show(Tagihan $tagihan): View
    {
        // Pastikan warga hanya bisa melihat tagihan miliknya sendiri
        abort_if($tagihan->user_id !== Auth::id(), 403, 'Akses ditolak. Anda tidak berhak melihat tagihan ini.');

        $pengaturan = Pengaturan::getSettings();

        return view('warga.tagihan.show', compact('tagihan', 'pengaturan'));
    }

    /**
     * Unggah bukti pembayaran QRIS oleh warga.
     */
    public function uploadBukti(Request $request, Tagihan $tagihan): RedirectResponse
    {
        abort_if($tagihan->user_id !== Auth::id(), 403, 'Akses ditolak.');

        $request->validate([
            'bukti_bayar' => ['required', 'image', 'mimes:jpeg,png,jpg,webp', 'max:3072'],
        ], [
            'bukti_bayar.required' => 'Pilih file foto atau screenshot bukti transfer terlebih dahulu.',
            'bukti_bayar.image' => 'File harus berupa format gambar (JPEG, PNG, JPG, WebP).',
            'bukti_bayar.max' => 'Ukuran file foto bukti maksimal 3MB.',
        ]);

        // Hapus bukti lama jika sebelumnya pernah upload
        if ($tagihan->bukti_bayar && Storage::disk('public')->exists($tagihan->bukti_bayar)) {
            Storage::disk('public')->delete($tagihan->bukti_bayar);
        }

        $path = $request->file('bukti_bayar')->store('bukti_bayar', 'public');

        $tagihan->update([
            'status' => 'menunggu_verifikasi',
            'metode_bayar' => 'qris',
            'bukti_bayar' => $path,
            'catatan_admin' => null, // Reset catatan jika sebelumnya ditolak
        ]);

        return back()->with('success', 'Bukti transfer QRIS berhasil diunggah! Pengurus RT/RW akan memverifikasi pembayaran Anda segera.');
    }
}
