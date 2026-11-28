@extends('layouts.admin')

@section('title', 'Dashboard Pengurus RT/RW')
@section('page_title', 'Dashboard Pengurus')
@section('page_subtitle', 'Selamat datang di panel pengurus ' . $pengaturan->nama_lingkungan)

@section('content')
<div class="space-y-8">

    <!-- Top Stats Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-5">
        <!-- Card 1: Warga Aktif -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Warga Aktif</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ number_format($totalWargaAktif) }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">Kepala Keluarga / Rumah</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-users"></i>
            </div>
        </div>

        <!-- Card 2: Pendaftaran Pending -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Approval Warga</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ number_format($wargaPending) }}</h3>
                <a href="{{ route('admin.warga.pending') }}" class="text-[11px] text-amber-600 font-semibold hover:underline mt-1 inline-block">
                    Lihat Pendaftaran &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-user-clock"></i>
            </div>
        </div>

        <!-- Card 3: Menunggu Verifikasi Pembayaran -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Verifikasi QRIS</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1">{{ number_format($tagihanMenungguVerifikasi) }}</h3>
                <a href="{{ route('admin.tagihan.verifikasi') }}" class="text-[11px] text-emerald-600 font-semibold hover:underline mt-1 inline-block">
                    Cek Bukti Transfer &rarr;
                </a>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <!-- Card 4: Pemasukan Bulan Ini -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemasukan Bulan Ini</p>
                <h3 class="text-2xl font-extrabold text-slate-800 mt-1">Rp{{ number_format($pendapatanBulanIni, 0, ',', '.') }}</h3>
                <p class="text-[11px] text-slate-500 mt-1">Periode {{ now()->translatedFormat('F Y') }}</p>
            </div>
            <div class="w-12 h-12 rounded-2xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-xl shrink-0">
                <i class="fa-solid fa-sack-dollar"></i>
            </div>
        </div>
    </div>

    <!-- Quick Action Banner -->
    <div class="bg-gradient-to-r from-blue-700 via-indigo-700 to-slate-900 rounded-3xl p-6 sm:p-8 text-white shadow-xl relative overflow-hidden">
        <div class="relative z-10 max-w-2xl">
            <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-white/20 text-white backdrop-blur-sm mb-3">
                <i class="fa-solid fa-bolt"></i> Aksi Cepat Pengurus
            </span>
            <h2 class="text-xl sm:text-2xl font-extrabold tracking-tight">Keluarkan Tagihan Iuran Warga Periode Ini</h2>
            <p class="text-blue-100 text-xs sm:text-sm mt-1.5">
                Generate tagihan otomatis ke seluruh warga aktif dengan rumus: 
                <span class="underline decoration-blue-300 font-semibold">(Lebar Rumah × Rp{{ number_format($pengaturan->tarif_per_meter_lebar, 0, ',', '.') }}) + (Anggota × Rp{{ number_format($pengaturan->tarif_per_anggota, 0, ',', '.') }}) + Biaya Dasar Rp{{ number_format($pengaturan->biaya_dasar, 0, ',', '.') }}</span>.
            </p>

            <div class="flex flex-wrap items-center gap-3 mt-5">
                <a href="{{ route('admin.tagihan.index') }}" class="px-5 py-2.5 rounded-xl bg-white text-blue-700 font-bold text-xs hover:bg-blue-50 shadow-md transition">
                    <i class="fa-solid fa-file-invoice-dollar mr-1"></i> Buka Kelola Tagihan
                </a>
                <a href="{{ route('admin.warga.create') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs border border-white/20 backdrop-blur-sm transition">
                    <i class="fa-solid fa-user-plus mr-1"></i> Tambah Warga
                </a>
                <a href="{{ route('admin.pengaturan.index') }}" class="px-5 py-2.5 rounded-xl bg-white/10 hover:bg-white/20 text-white font-semibold text-xs border border-white/20 backdrop-blur-sm transition">
                    <i class="fa-solid fa-qrcode mr-1"></i> Atur QRIS & Tarif
                </a>
            </div>
        </div>

        <div class="absolute -right-8 -bottom-8 text-white/5 text-[180px] pointer-events-none select-none">
            <i class="fa-solid fa-receipt"></i>
        </div>
    </div>

    <!-- Latest Transactions Table -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
            <div>
                <h3 class="font-extrabold text-slate-800 text-base">Aktivitas Tagihan Terbaru</h3>
                <p class="text-xs text-slate-500 mt-0.5">Daftar transaksi retribusi warga yang baru saja dibuat atau dibayar</p>
            </div>
            <a href="{{ route('admin.tagihan.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                Lihat Semua Tagihan &rarr;
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Warga / Rumah</th>
                        <th class="py-3.5 px-6">Periode</th>
                        <th class="py-3.5 px-6">Rincian Hitungan</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Status</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($tagihanTerbaru as $tagihan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6">
                                <div class="font-bold text-slate-800">{{ $tagihan->user->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">{{ $tagihan->user->blok_rumah }} &bull; {{ $tagihan->user->no_hp }}</div>
                            </td>
                            <td class="py-4 px-6">
                                <span class="font-semibold text-slate-700">{{ $tagihan->periode }}</span>
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-500">
                                <div>Lebar {{ $tagihan->lebar_rumah }}m &bull; {{ $tagihan->jumlah_anggota_keluarga }} Orang</div>
                                <div class="text-[11px] text-slate-400 mt-0.5">Biaya dasar: Rp{{ number_format($tagihan->biaya_dasar, 0, ',', '.') }}</div>
                            </td>
                            <td class="py-4 px-6 font-extrabold text-slate-900">
                                Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($tagihan->status === 'lunas')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i> Lunas
                                    </span>
                                @elseif($tagihan->status === 'menunggu_verifikasi')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200">
                                        <i class="fa-solid fa-clock text-[10px]"></i> Verifikasi
                                    </span>
                                @elseif($tagihan->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-circle-xmark text-[10px]"></i> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fa-solid fa-hourglass-start text-[10px]"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                @if($tagihan->status === 'menunggu_verifikasi')
                                    <a href="{{ route('admin.tagihan.verifikasi') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                        Verifikasi
                                    </a>
                                @elseif($tagihan->status === 'belum_bayar')
                                    <form action="{{ route('admin.tagihan.bayar-tunai', $tagihan) }}" method="POST" class="inline" onsubmit="return confirm('Konfirmasi pembayaran tunai untuk tagihan ini?')">
                                        @csrf
                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition">
                                            Bayar Tunai
                                        </button>
                                    </form>
                                @else
                                    <span class="text-xs text-slate-400 font-semibold">{{ ucfirst(str_replace('_', ' ', $tagihan->metode_bayar ?? '')) }}</span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-10 text-slate-400">
                                <i class="fa-regular fa-folder-open text-4xl mb-2 text-slate-300 block"></i>
                                Belum ada tagihan yang dibuat. Silakan generate tagihan bulanan!
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>
@endsection
