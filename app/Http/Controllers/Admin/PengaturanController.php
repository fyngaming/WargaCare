<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaturan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;

class PengaturanController extends Controller
{
    /**
     * Tampilkan formulir pengaturan QRIS dan tarif retribusi lingkungan.
     */
    public function index(): View
    {
        $pengaturan = Pengaturan::getSettings();

        return view('admin.pengaturan.index', compact('pengaturan'));
    }

    /**
     * Simpan perubahan pengaturan QRIS dan tarif retribusi.
     */
    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama_lingkungan' => ['required', 'string', 'max:100'],
            'tarif_per_meter_lebar' => ['required', 'numeric', 'min:0'],
            'tarif_per_anggota' => ['required', 'numeric', 'min:0'],
            'biaya_dasar' => ['required', 'numeric', 'min:0'],
            'catatan_qris' => ['nullable', 'string', 'max:1000'],
            'gambar_qris' => ['nullable', 'image', 'mimes:jpeg,png,jpg,webp', 'max:2048'],
        ], [
            'nama_lingkungan.required' => 'Nama lingkungan RT/RW wajib diisi.',
            'tarif_per_meter_lebar.required' => 'Tarif per meter lebar wajib diisi.',
            'tarif_per_anggota.required' => 'Tarif per anggota keluarga wajib diisi.',
            'biaya_dasar.required' => 'Biaya dasar retribusi wajib diisi.',
            'gambar_qris.image' => 'File QRIS harus berupa gambar.',
            'gambar_qris.max' => 'Ukuran gambar QRIS maksimal 2MB.',
        ]);

        $pengaturan = Pengaturan::getSettings();

        // Proses unggah gambar QRIS jika diunggah baru
        if ($request->hasFile('gambar_qris')) {
            // Hapus gambar lama jika ada
            if ($pengaturan->gambar_qris && Storage::disk('public')->exists($pengaturan->gambar_qris)) {
                Storage::disk('public')->delete($pengaturan->gambar_qris);
            }

            $path = $request->file('gambar_qris')->store('qris', 'public');
            $pengaturan->gambar_qris = $path;
        }

        $pengaturan->nama_lingkungan = $validated['nama_lingkungan'];
        $pengaturan->tarif_per_meter_lebar = $validated['tarif_per_meter_lebar'];
        $pengaturan->tarif_per_anggota = $validated['tarif_per_anggota'];
        $pengaturan->biaya_dasar = $validated['biaya_dasar'];
        $pengaturan->catatan_qris = $validated['catatan_qris'];
        $pengaturan->save();

        return back()->with('success', 'Pengaturan tarif retribusi dan gambar QRIS RT/RW berhasil disimpan!');
    }
}
