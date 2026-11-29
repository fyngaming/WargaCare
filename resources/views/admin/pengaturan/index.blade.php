@extends('layouts.admin')

@section('title', 'Pengaturan QRIS & Tarif Air')
@section('page_title', 'Pengaturan QRIS & Tarif Air')
@section('page_subtitle', 'Konfigurasi tarif air per meter kubik (m³) dan gambar QR Code pembayaran QRIS')

@section('content')
<div class="max-w-4xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100">
            <h3 class="font-extrabold text-slate-900 text-base">Konfigurasi Tarif Air & QRIS</h3>
            <p class="text-xs text-slate-500 mt-1">Perubahan tarif ini akan otomatis diterapkan saat menghitung pemakaian air warga.</p>
        </div>

        <form action="{{ route('admin.pengaturan.update') }}" method="POST" enctype="multipart/form-data" class="p-6 sm:p-8 space-y-6">
            @csrf
            @method('PUT')

            <!-- Nama Lingkungan -->
            <div>
                <label for="nama_lingkungan" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Lingkungan RT / RW / Pengelola Air</label>
                <input type="text" id="nama_lingkungan" name="nama_lingkungan" value="{{ old('nama_lingkungan', $pengaturan->nama_lingkungan) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 focus:ring-4 focus:ring-blue-100 text-sm font-semibold outline-none transition">
                @error('nama_lingkungan')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Tarif Air per Meter Kubik -->
            <div class="bg-blue-50/70 p-6 rounded-2xl border border-blue-100 space-y-3">
                <div class="flex items-center gap-3">
                    <div class="w-10 h-10 rounded-xl bg-blue-600 text-white flex items-center justify-center text-lg shadow-md shadow-blue-500/20">
                        <i class="fa-solid fa-faucet-drip"></i>
                    </div>
                    <div>
                        <h4 class="text-sm font-extrabold text-slate-900">Tarif Air per Meter Kubik (m³)</h4>
                        <p class="text-xs text-slate-500">Nominal biaya air yang dikenakan untuk setiap 1 meter kubik (m³) pemakaian.</p>
                    </div>
                </div>

                <div class="max-w-md pt-2">
                    <label for="tarif_per_m3" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">
                        Besaran Tarif per m³
                    </label>
                    <div class="relative">
                        <span class="absolute inset-y-0 left-0 pl-4 flex items-center text-sm font-bold text-slate-400 pointer-events-none">Rp</span>
                        <input type="number" min="0" step="100" id="tarif_per_m3" name="tarif_per_m3" 
                            value="{{ old('tarif_per_m3', $pengaturan->tarif_per_m3 ?? 1000) }}" required
                            class="w-full pl-12 pr-4 py-3 rounded-xl border border-slate-200 bg-white focus:border-blue-600 text-base font-extrabold text-blue-700 outline-none transition">
                        <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-slate-400 pointer-events-none">/ m³</span>
                    </div>
                    @error('tarif_per_m3')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Rumus Transparan -->
                <div class="bg-white/90 p-4 rounded-xl border border-blue-200/60 text-xs text-slate-600 flex items-start gap-2.5">
                    <i class="fa-solid fa-circle-info text-blue-600 mt-0.5 shrink-0"></i>
                    <div>
                        <span class="font-bold text-slate-800">Rumus Tagihan Otomatis:</span>
                        <p class="mt-0.5 text-slate-600">
                            <b>Total Tagihan</b> = (<b>Meteran Bulan Terakhir</b> &minus; <b>Meteran Bulan Lalu</b>) &times; <b>Tarif per m³</b>
                        </p>
                    </div>
                </div>
            </div>

            <!-- Upload & Preview QRIS -->
            <div class="pt-2">
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Foto / Gambar QRIS Resmi RT/RW</label>
                
                <div class="grid grid-cols-1 md:grid-cols-2 gap-6 items-start">
                    <!-- Preview Box -->
                    <div class="p-4 rounded-2xl border border-slate-200 bg-slate-50 text-center flex flex-col items-center justify-center min-h-[200px]">
                        @if($pengaturan->gambar_qris && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturan->gambar_qris))
                            <img src="{{ asset('storage/' . $pengaturan->gambar_qris) }}" alt="QRIS RT/RW" class="max-h-52 rounded-xl shadow-md border border-slate-200 object-contain">
                            <span class="text-[11px] font-semibold text-emerald-600 mt-2 flex items-center gap-1">
                                <i class="fa-solid fa-circle-check"></i> QRIS aktif terpasang
                            </span>
                        @else
                            <div class="w-20 h-20 rounded-2xl bg-slate-200 text-slate-400 flex items-center justify-center text-3xl mb-2">
                                <i class="fa-solid fa-qrcode"></i>
                            </div>
                            <p class="text-xs text-slate-500 font-medium">Belum ada foto QRIS yang diunggah.</p>
                            <p class="text-[11px] text-slate-400">Silakan unggah QRIS kas RT/RW agar warga bisa scan saat bayar.</p>
                        @endif
                    </div>

                    <!-- Input Upload File -->
                    <div class="space-y-3">
                        <div class="border-2 border-dashed border-slate-200 rounded-2xl p-5 text-center hover:border-blue-400 transition cursor-pointer" onclick="document.getElementById('gambar_qris').click()">
                            <i class="fa-solid fa-cloud-arrow-up text-3xl text-blue-500 mb-2"></i>
                            <p class="text-xs font-bold text-slate-700">Pilih File Foto QRIS Baru</p>
                            <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WebP (Maks. 2MB)</p>
                            <input type="file" id="gambar_qris" name="gambar_qris" accept="image/*" class="hidden" onchange="document.getElementById('file-name').innerText = this.files[0]?.name || ''">
                        </div>
                        <p id="file-name" class="text-xs text-blue-600 font-semibold truncate text-center"></p>

                        <div>
                            <label for="catatan_qris" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">Panduan / Catatan Transfer untuk Warga</label>
                            <textarea id="catatan_qris" name="catatan_qris" rows="3"
                                placeholder="Tulis instruksi misal nama pemilik rekening QRIS atau panduan konfirmasi..."
                                class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-600 text-xs outline-none transition">{{ old('catatan_qris', $pengaturan->catatan_qris) }}</textarea>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Submit Button -->
            <div class="pt-4 border-t border-slate-100 flex justify-end">
                <button type="submit" class="px-6 py-3 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-sm shadow-lg shadow-blue-600/30 transition">
                    <i class="fa-solid fa-floppy-disk mr-1.5"></i> Simpan Pengaturan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
