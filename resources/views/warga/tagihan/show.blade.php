@extends('layouts.warga')

@section('title', 'Bayar Tagihan Air ' . $tagihan->periode)

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <!-- Tombol Kembali -->
    <a href="{{ route('warga.dashboard') }}" class="inline-flex items-center gap-2 text-xs font-bold text-slate-500 hover:text-slate-800 transition">
        <i class="fa-solid fa-arrow-left"></i> Kembali ke Daftar Tagihan
    </a>

    <!-- Card Pembayaran QRIS -->
    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-lg p-6 sm:p-8 space-y-6">
        
        <!-- Header Info -->
        <div class="text-center space-y-1">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-blue-50 text-blue-700">
                <i class="fa-solid fa-faucet-drip"></i> Tagihan Air Periode {{ $tagihan->periode }}
            </span>
            <h2 class="text-3xl font-black text-slate-900 tracking-tight pt-1">
                Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
            </h2>
            <button onclick="salinNominal('{{ (int) $tagihan->total_tagihan }}')" class="text-xs text-blue-600 hover:underline font-bold inline-flex items-center gap-1">
                <i class="fa-regular fa-copy"></i> Salin Nominal
            </button>
            <p id="copy-msg" class="text-[11px] text-emerald-600 font-bold hidden">Nominal berhasil disalin!</p>
        </div>

        <!-- Rincian Pemakaian Air Transparan -->
        <div class="p-4 rounded-2xl bg-blue-50/70 border border-blue-100 text-xs text-slate-700 space-y-2">
            <p class="font-extrabold text-blue-900 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                <i class="fa-solid fa-gauge-high text-blue-600"></i> Rincian Pemakaian Air Anda:
            </p>
            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2 text-center pt-1">
                <div class="bg-white p-2.5 rounded-xl border border-slate-200 shadow-sm">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">Meter Lalu</span>
                    <span class="font-extrabold text-slate-800 text-xs mt-0.5 block">{{ number_format($tagihan->meter_awal, 1, ',', '.') }} m³</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-slate-200 shadow-sm">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">Meter Ini</span>
                    <span class="font-extrabold text-blue-700 text-xs mt-0.5 block">{{ number_format($tagihan->meter_akhir, 1, ',', '.') }} m³</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-blue-300 shadow-sm">
                    <span class="text-[10px] text-blue-600 font-bold block uppercase">Pemakaian</span>
                    <span class="font-black text-blue-600 text-xs mt-0.5 block">{{ number_format($tagihan->jumlah_pemakaian, 1, ',', '.') }} m³</span>
                </div>
                <div class="bg-white p-2.5 rounded-xl border border-slate-200 shadow-sm">
                    <span class="text-[10px] text-slate-400 font-bold block uppercase">Tarif/m³</span>
                    <span class="font-extrabold text-slate-800 text-xs mt-0.5 block">Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }}</span>
                </div>
            </div>
            <p class="text-[11px] text-slate-500 text-center pt-1 border-t border-blue-100">
                Hitungan: ({{ number_format($tagihan->meter_akhir, 1, ',', '.') }} &minus; {{ number_format($tagihan->meter_awal, 1, ',', '.') }}) &times; Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }} = <b class="text-blue-900">Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</b>
            </p>
        </div>

        <!-- Status Box Jika Ditolak -->
        @if($tagihan->status === 'ditolak')
            <div class="p-4 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs space-y-1">
                <p class="font-bold flex items-center gap-1.5">
                    <i class="fa-solid fa-circle-exclamation text-rose-600 text-sm"></i> Pembayaran Sebelumnya Ditolak
                </p>
                <p class="font-medium">Alasan: {{ $tagihan->catatan_admin ?? 'Bukti transfer tidak valid atau nominal belum sesuai.' }}</p>
                <p class="text-[11px] text-rose-600 font-semibold pt-1">Silakan lakukan transfer ulang atau unggah bukti pembayaran yang sah.</p>
            </div>
        @endif

        <!-- QRIS Display Section -->
        <div class="bg-slate-50 border border-slate-200 rounded-3xl p-6 text-center space-y-4">
            <p class="text-xs font-bold text-slate-700 uppercase tracking-wider">QRIS Resmi {{ $pengaturan->nama_lingkungan }}</p>

            <div class="bg-white p-4 rounded-2xl inline-block shadow-sm border border-slate-200 mx-auto max-w-[260px]">
                @if($pengaturan->gambar_qris && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturan->gambar_qris))
                    <img id="qris-image" src="{{ asset('storage/' . $pengaturan->gambar_qris) }}" alt="QRIS RT/RW" class="w-full h-auto rounded-lg">
                @else
                    <div class="w-48 h-48 bg-slate-100 flex flex-col items-center justify-center text-slate-400 rounded-lg">
                        <i class="fa-solid fa-qrcode text-5xl mb-2"></i>
                        <span class="text-xs font-semibold">QRIS Belum Diunggah</span>
                    </div>
                @endif
            </div>

            <!-- Tombol Download QRIS untuk Warga HP -->
            @if($pengaturan->gambar_qris && \Illuminate\Support\Facades\Storage::disk('public')->exists($pengaturan->gambar_qris))
                <div>
                    <a href="{{ asset('storage/' . $pengaturan->gambar_qris) }}" download="QRIS_{{ preg_replace('/\s+/', '_', $pengaturan->nama_lingkungan) }}.png"
                        class="inline-flex items-center gap-2 px-4 py-2 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs shadow-md transition">
                        <i class="fa-solid fa-download"></i>
                        <span>Simpan Gambar QRIS ke Galeri HP</span>
                    </a>
                    <p class="text-[11px] text-slate-400 mt-1">Bisa di-scan langsung via m-Banking/DANA/GoPay/OVO dari galeri foto HP Anda.</p>
                </div>
            @endif

            <!-- Panduan -->
            @if($pengaturan->catatan_qris)
                <div class="text-[11px] text-slate-500 bg-white/80 p-3 rounded-xl border border-slate-200 text-left">
                    <p class="font-bold text-slate-700 mb-0.5"><i class="fa-solid fa-circle-info text-blue-500 mr-1"></i> Panduan Transfer:</p>
                    <p>{{ $pengaturan->catatan_qris }}</p>
                </div>
            @endif
        </div>

        <!-- Form Upload Bukti Transfer -->
        @if($tagihan->status !== 'lunas')
            <div class="space-y-4 pt-2">
                <h4 class="font-extrabold text-slate-900 text-sm flex items-center gap-2">
                    <i class="fa-solid fa-cloud-arrow-up text-blue-600"></i>
                    Unggah Bukti Transfer QRIS
                </h4>

                <form action="{{ route('warga.tagihan.bayar', $tagihan) }}" method="POST" enctype="multipart/form-data" class="space-y-4">
                    @csrf

                    <div class="border-2 border-dashed border-slate-300 rounded-2xl p-5 text-center hover:border-blue-500 transition cursor-pointer bg-slate-50/50" onclick="document.getElementById('bukti_bayar').click()">
                        <i class="fa-solid fa-receipt text-3xl text-blue-500 mb-2"></i>
                        <p class="text-xs font-bold text-slate-700">Pilih Foto Bukti / Screenshot Transfer</p>
                        <p class="text-[11px] text-slate-400 mt-1">Format: JPG, PNG, atau WebP (Maks. 3MB)</p>
                        <input type="file" id="bukti_bayar" name="bukti_bayar" accept="image/*" required class="hidden" onchange="previewBukti(this)">
                    </div>

                    <div id="preview-box" class="hidden text-center space-y-2">
                        <img id="preview-img" src="" alt="Preview Bukti" class="max-h-48 mx-auto rounded-xl shadow-md border border-slate-200">
                        <p id="file-name" class="text-xs text-slate-600 font-semibold"></p>
                    </div>

                    <button type="submit" class="w-full py-3.5 px-4 rounded-xl bg-gradient-to-r from-emerald-600 to-teal-600 hover:from-emerald-700 hover:to-teal-700 text-white font-bold text-sm shadow-lg shadow-emerald-600/30 transition">
                        <i class="fa-solid fa-paper-plane mr-1.5"></i> Kirim Bukti Pembayaran
                    </button>
                </form>
            </div>
        @else
            <!-- Jika Lunas -->
            <div class="p-4 rounded-2xl bg-emerald-50 border border-emerald-200 text-center space-y-1">
                <i class="fa-solid fa-circle-check text-emerald-600 text-3xl mb-1"></i>
                <h4 class="font-bold text-emerald-800 text-base">Tagihan Air Ini Telah Lunas!</h4>
                <p class="text-xs text-emerald-700">
                    Dibayar pada {{ $tagihan->tanggal_bayar?->translatedFormat('d F Y H:i') }} WIB via {{ $tagihan->metode_bayar === 'tunai_admin' ? 'Tunai Pengurus' : 'QRIS' }}.
                </p>
            </div>
        @endif

        <!-- Bukti yang Sudah Diunggah Sebelumnya -->
        @if($tagihan->bukti_bayar)
            <div class="pt-4 border-t border-slate-100">
                <p class="text-xs font-bold text-slate-700 mb-2">Bukti Pembayaran Terakhir:</p>
                <div class="p-3 rounded-2xl bg-slate-50 border border-slate-200 flex items-center justify-between">
                    <div class="flex items-center gap-3">
                        <img src="{{ asset('storage/' . $tagihan->bukti_bayar) }}" alt="Bukti" class="w-12 h-12 object-cover rounded-lg border border-slate-200">
                        <div>
                            <p class="text-xs font-bold text-slate-800">Status: {{ ucfirst(str_replace('_', ' ', $tagihan->status)) }}</p>
                            <p class="text-[11px] text-slate-400">Diunggah: {{ $tagihan->updated_at->diffForHumans() }}</p>
                        </div>
                    </div>
                    <a href="{{ asset('storage/' . $tagihan->bukti_bayar) }}" target="_blank" class="text-xs text-blue-600 font-bold hover:underline">
                        Lihat Asli
                    </a>
                </div>
            </div>
        @endif

    </div>

</div>

@push('scripts')
<script>
    function salinNominal(nominal) {
        navigator.clipboard.writeText(nominal).then(() => {
            const msg = document.getElementById('copy-msg');
            msg.classList.remove('hidden');
            setTimeout(() => msg.classList.add('hidden'), 3000);
        });
    }

    function previewBukti(input) {
        if (input.files && input.files[0]) {
            const reader = new FileReader();
            reader.onload = function(e) {
                document.getElementById('preview-img').src = e.target.result;
                document.getElementById('preview-box').classList.remove('hidden');
                document.getElementById('file-name').innerText = input.files[0].name;
            }
            reader.readAsDataURL(input.files[0]);
        }
    }
</script>
@endpush
@endsection
