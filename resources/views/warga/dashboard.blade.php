@extends('layouts.warga')

@section('title', 'Tagihan Saya')

@section('content')
<div class="space-y-6">

    <!-- Resident Profile Header Card -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 rounded-3xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm mb-2">
                    <i class="fa-solid fa-house-chimney"></i> {{ $user->blok_rumah }}
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Halo, {{ $user->name }}</h2>
                <p class="text-blue-100 text-xs mt-1">
                    Lebar Rumah: <span class="font-bold text-white">{{ $user->lebar_rumah }} Meter</span> &bull; 
                    Keluarga: <span class="font-bold text-white">{{ $user->jumlah_anggota_keluarga }} Jiwa</span>
                </p>
            </div>

            <!-- Total Tunggakan Badge -->
            <div class="bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl text-right sm:text-right">
                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-200">Total Perlu Dibayar</p>
                <h3 class="text-2xl font-black text-white mt-0.5">Rp{{ number_format($totalTunggakan, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="absolute -right-6 -bottom-6 text-white/5 text-[150px] pointer-events-none select-none">
            <i class="fa-solid fa-receipt"></i>
        </div>
    </div>

    <!-- Section: Tagihan Aktif -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-bell text-blue-600"></i>
                Tagihan Aktif / Perlu Tindakan
            </h3>
            <span class="text-xs text-slate-500 font-semibold">{{ $tagihansAktif->count() }} Tagihan</span>
        </div>

        @forelse($tagihansAktif as $tagihan)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 transition hover:shadow-md">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <!-- Detail Periode & Hitungan -->
                    <div class="space-y-3 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-base font-extrabold text-slate-900">
                                Tagihan Iuran {{ $tagihan->periode }}
                            </span>

                            @if($tagihan->status === 'menunggu_verifikasi')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                    <i class="fa-solid fa-clock text-[10px]"></i> Menunggu Verifikasi Admin
                                </span>
                            @elseif($tagihan->status === 'ditolak')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fa-solid fa-circle-exclamation text-[10px]"></i> Pembayaran Ditolak
                                </span>
                            @else
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                    <i class="fa-solid fa-circle-xmark text-[10px]"></i> Belum Dibayar
                                </span>
                            @endif
                        </div>

                        <!-- Catatan Alasan Ditolak jika ada -->
                        @if($tagihan->status === 'ditolak' && $tagihan->catatan_admin)
                            <div class="p-3.5 rounded-2xl bg-rose-50 border border-rose-200 text-rose-800 text-xs">
                                <p class="font-bold flex items-center gap-1.5">
                                    <i class="fa-solid fa-triangle-exclamation text-rose-600"></i> Catatan dari Pengurus RT/RW:
                                </p>
                                <p class="mt-1 font-medium">{{ $tagihan->catatan_admin }}</p>
                                <p class="mt-1 text-[11px] text-rose-600 font-semibold">Silakan periksa dan unggah ulang bukti transfer yang benar.</p>
                            </div>
                        @endif

                        <!-- Rincian Transparansi Tarif -->
                        <div class="p-3.5 rounded-2xl bg-slate-50 border border-slate-100 text-xs text-slate-600 space-y-1.5">
                            <p class="font-bold text-slate-700 uppercase tracking-wider text-[10px]">Rincian Perhitungan Iuran Lingkungan:</p>
                            <div class="flex justify-between items-center text-slate-600">
                                <span>Lebar Depan Rumah ({{ $tagihan->lebar_rumah }}m &times; Rp{{ number_format($tagihan->tarif_per_meter_lebar, 0, ',', '.') }}):</span>
                                <span class="font-bold text-slate-800">Rp{{ number_format($tagihan->subtotal_lebar, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-slate-600">
                                <span>Anggota Keluarga ({{ $tagihan->jumlah_anggota_keluarga }} Jiwa &times; Rp{{ number_format($tagihan->tarif_per_anggota, 0, ',', '.') }}):</span>
                                <span class="font-bold text-slate-800">Rp{{ number_format($tagihan->subtotal_anggota, 0, ',', '.') }}</span>
                            </div>
                            <div class="flex justify-between items-center text-slate-600 border-t border-slate-200/60 pt-1">
                                <span>Biaya Dasar / Abonemen Lingkungan:</span>
                                <span class="font-bold text-slate-800">Rp{{ number_format($tagihan->biaya_dasar, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total & Tombol Bayar -->
                    <div class="sm:text-right shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 flex sm:flex-col justify-between items-center sm:items-end gap-3">
                        <div>
                            <p class="text-[11px] font-bold text-slate-400 uppercase tracking-wider">Total Tagihan</p>
                            <h4 class="text-2xl font-black text-slate-900 mt-0.5">Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</h4>
                        </div>

                        <a href="{{ route('warga.tagihan.show', $tagihan) }}" class="px-5 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-blue-600/20 transition flex items-center gap-2">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>{{ $tagihan->status === 'menunggu_verifikasi' ? 'Lihat Bukti' : 'Bayar via QRIS' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl p-8 border border-slate-200/80 text-center shadow-sm">
                <div class="w-14 h-14 rounded-2xl bg-emerald-50 text-emerald-500 mx-auto flex items-center justify-center text-2xl mb-3">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h4 class="font-bold text-slate-800 text-base">Alhamdulillah, Tidak Ada Tunggakan!</h4>
                <p class="text-xs text-slate-500 mt-1">Semua tagihan iuran lingkungan rumah Anda saat ini telah lunas.</p>
            </div>
        @endforelse
    </div>

    <!-- Section: Riwayat Pembayaran Lunas -->
    @if($tagihansLunas->isNotEmpty())
        <div class="space-y-3 pt-4">
            <h3 class="font-extrabold text-slate-800 text-sm flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-slate-500"></i>
                Riwayat Pembayaran Sebelumnya
            </h3>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm divide-y divide-slate-100 overflow-hidden">
                @foreach($tagihansLunas as $lunas)
                    <div class="p-4 sm:p-5 flex items-center justify-between hover:bg-slate-50/60 transition">
                        <div class="flex items-center gap-3.5">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base shrink-0">
                                <i class="fa-solid fa-check-double"></i>
                            </div>
                            <div>
                                <h5 class="font-bold text-slate-800 text-sm">Iuran {{ $lunas->periode }}</h5>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    Lunas via {{ $lunas->metode_bayar === 'tunai_admin' ? 'Tunai (Pengurus RT)' : 'QRIS' }} &bull; {{ $lunas->tanggal_bayar?->translatedFormat('d M Y') }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <span class="font-extrabold text-slate-900 text-sm">Rp{{ number_format($lunas->total_tagihan, 0, ',', '.') }}</span>
                            <span class="block text-[11px] font-bold text-emerald-600">Lunas</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
