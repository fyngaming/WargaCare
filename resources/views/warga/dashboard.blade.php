@extends('layouts.warga')

@section('title', 'Tagihan Air Saya')

@section('content')
<div class="space-y-6">

    <!-- Resident Profile Header Card -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 rounded-3xl p-6 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4">
            <div>
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm mb-2">
                    <i class="fa-solid fa-house-chimney"></i> {{ $user->blok_rumah ?? 'Warga RT/RW' }}
                </span>
                <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Halo, {{ $user->name }}</h2>
                <p class="text-blue-100 text-xs mt-1 flex items-center gap-2">
                    <span><i class="fa-brands fa-whatsapp text-emerald-400"></i> {{ $user->no_hp }}</span>
                    &bull; 
                    <span class="text-white/80"><i class="fa-solid fa-faucet-drip text-cyan-300"></i> Pelanggan Air Bersih</span>
                </p>
            </div>

            <!-- Total Tunggakan Badge -->
            <div class="bg-white/10 backdrop-blur-md border border-white/20 p-4 rounded-2xl text-right sm:text-right">
                <p class="text-[11px] font-bold uppercase tracking-wider text-blue-200">Total Perlu Dibayar</p>
                <h3 class="text-2xl font-black text-white mt-0.5">Rp{{ number_format($totalTunggakan, 0, ',', '.') }}</h3>
            </div>
        </div>

        <div class="absolute -right-6 -bottom-6 text-white/5 text-[150px] pointer-events-none select-none">
            <i class="fa-solid fa-faucet-drip"></i>
        </div>
    </div>

    <!-- Section: Tagihan Aktif -->
    <div class="space-y-4">
        <div class="flex items-center justify-between">
            <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-bell text-blue-600"></i>
                Tagihan Air Aktif / Perlu Dibayar
            </h3>
            <span class="text-xs text-slate-500 font-semibold">{{ $tagihansAktif->count() }} Tagihan</span>
        </div>

        @forelse($tagihansAktif as $tagihan)
            <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-5 sm:p-6 transition hover:shadow-md">
                <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
                    <!-- Detail Periode & Hitungan Air -->
                    <div class="space-y-3 flex-1">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="text-base font-extrabold text-slate-900">
                                Tagihan Air Periode {{ $tagihan->periode }}
                            </span>

                            @if($tagihan->status === 'menunggu_verifikasi')
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                    <i class="fa-solid fa-clock text-[10px]"></i> Menunggu Verifikasi Pengurus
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

                        <!-- Tabel Rincian Pemakaian Air Transparan -->
                        <div class="p-4 rounded-2xl bg-blue-50/50 border border-blue-100/80 text-xs text-slate-700 space-y-2">
                            <p class="font-bold text-blue-900 uppercase tracking-wider text-[11px] flex items-center gap-1.5">
                                <i class="fa-solid fa-gauge-high text-blue-600"></i> Rincian Pemakaian Meteran Air:
                            </p>
                            
                            <div class="grid grid-cols-2 sm:grid-cols-4 gap-2.5 pt-1">
                                <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Meter Bulan Lalu</span>
                                    <p class="font-extrabold text-slate-800 text-sm mt-0.5">{{ number_format($tagihan->meter_awal, 1, ',', '.') }} m³</p>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Meter Bulan Ini</span>
                                    <p class="font-extrabold text-blue-700 text-sm mt-0.5">{{ number_format($tagihan->meter_akhir, 1, ',', '.') }} m³</p>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-blue-200 shadow-sm text-center">
                                    <span class="text-[10px] font-bold text-blue-600 uppercase">Pemakaian (m³)</span>
                                    <p class="font-black text-blue-600 text-sm mt-0.5">{{ number_format($tagihan->jumlah_pemakaian, 1, ',', '.') }} m³</p>
                                </div>
                                <div class="bg-white p-2.5 rounded-xl border border-slate-100 shadow-sm text-center">
                                    <span class="text-[10px] font-bold text-slate-400 uppercase">Tarif per m³</span>
                                    <p class="font-extrabold text-slate-800 text-sm mt-0.5">Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }}</p>
                                </div>
                            </div>

                            <div class="pt-1.5 border-t border-blue-100 flex justify-between items-center text-slate-600">
                                <span>Perhitungan: ({{ number_format($tagihan->meter_akhir, 1, ',', '.') }} &minus; {{ number_format($tagihan->meter_awal, 1, ',', '.') }}) &times; Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }}</span>
                                <span class="font-extrabold text-blue-900 text-sm">= Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}</span>
                            </div>
                        </div>
                    </div>

                    <!-- Total & Tombol Bayar -->
                    <div class="sm:text-right shrink-0 pt-2 sm:pt-0 border-t sm:border-t-0 border-slate-100 flex sm:flex-col justify-between items-center sm:items-end gap-3">
                        <div>
                            <span class="text-[11px] font-bold text-slate-400 uppercase">Total Tagihan</span>
                            <h4 class="text-2xl font-black text-slate-900 mt-0.5">
                                Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                            </h4>
                        </div>

                        <a href="{{ route('warga.tagihan.show', $tagihan) }}" 
                            class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5">
                            <i class="fa-solid fa-qrcode"></i>
                            <span>{{ $tagihan->status === 'menunggu_verifikasi' ? 'Lihat Bukti Bayar' : 'Bayar via QRIS' }}</span>
                        </a>
                    </div>
                </div>
            </div>
        @empty
            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-10 text-center space-y-3">
                <div class="w-16 h-16 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-3xl mx-auto">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
                <h4 class="text-base font-extrabold text-slate-900">Alhamdulillah, Tidak Ada Tunggakan Air!</h4>
                <p class="text-xs text-slate-500 max-w-sm mx-auto">Semua tagihan pemakaian air rumah Anda saat ini telah lunas. Terima kasih atas ketertiban Anda!</p>
            </div>
        @endforelse
    </div>

    <!-- Section: Riwayat Pembayaran Tagihan Air yang Sudah Lunas -->
    @if($tagihansLunas->isNotEmpty())
        <div class="space-y-4 pt-2">
            <h3 class="font-extrabold text-slate-900 text-base flex items-center gap-2">
                <i class="fa-solid fa-clock-rotate-left text-slate-400"></i>
                Riwayat Pembayaran Lunas
            </h3>

            <div class="bg-white rounded-3xl border border-slate-100 shadow-sm divide-y divide-slate-100 overflow-hidden">
                @foreach($tagihansLunas as $lunas)
                    <div class="p-4 sm:p-5 flex items-center justify-between hover:bg-slate-50/60 transition">
                        <div class="flex items-center gap-3">
                            <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg shrink-0">
                                <i class="fa-solid fa-check"></i>
                            </div>
                            <div>
                                <h5 class="text-xs sm:text-sm font-extrabold text-slate-900">Tagihan Air {{ $lunas->periode }}</h5>
                                <p class="text-[11px] text-slate-400 mt-0.5">
                                    Pemakaian: <b class="text-slate-700">{{ number_format($lunas->jumlah_pemakaian, 1, ',', '.') }} m³</b> ({{ number_format($lunas->meter_awal, 1, ',', '.') }} &rarr; {{ number_format($lunas->meter_akhir, 1, ',', '.') }}) &bull; Lunas pada {{ $lunas->tanggal_bayar?->translatedFormat('d M Y') ?? '-' }}
                                </p>
                            </div>
                        </div>

                        <div class="text-right">
                            <p class="text-xs sm:text-sm font-extrabold text-slate-900">Rp{{ number_format($lunas->total_tagihan, 0, ',', '.') }}</p>
                            <span class="inline-block text-[10px] font-bold uppercase text-emerald-600 bg-emerald-50 px-2 py-0.5 rounded-full mt-0.5">
                                {{ $lunas->metode_bayar === 'tunai_admin' ? 'Tunai' : 'QRIS' }}
                            </span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    @endif

</div>
@endsection
