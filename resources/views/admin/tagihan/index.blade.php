@extends('layouts.admin')

@section('title', 'Kelola Tagihan & Iuran Warga')
@section('page_title', 'Kelola Tagihan Iuran')
@section('page_subtitle', 'Generate massal, pantau pelunasan, dan terima pembayaran tunai warga')

@section('content')
<div class="space-y-6">

    <!-- Top Summary & Filter Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-3 gap-4">
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tagihan Periode Ini</p>
            <h3 class="text-xl font-extrabold text-slate-900 mt-1">Rp{{ number_format($totalNominal, 0, ',', '.') }}</h3>
            <p class="text-[11px] text-slate-400 mt-0.5">Bulan {{ $tagihans->first()?->nama_bulan ?? $bulan }} {{ $tahun }}</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Telah Lunas Diterima</p>
            <h3 class="text-xl font-extrabold text-emerald-600 mt-1">Rp{{ number_format($totalLunas, 0, ',', '.') }}</h3>
            <p class="text-[11px] text-emerald-500 mt-0.5">Sudah masuk ke kas RT/RW</p>
        </div>

        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Tunggakan / Belum Lunas</p>
            <h3 class="text-xl font-extrabold text-rose-600 mt-1">{{ number_format($countBelumLunas) }} Rumah</h3>
            <p class="text-[11px] text-rose-500 mt-0.5">Belum melunasi iuran</p>
        </div>
    </div>

    <!-- Filter & Action Toolbar -->
    <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4">
        <!-- Filter Form -->
        <form action="{{ route('admin.tagihan.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <!-- Bulan -->
            <select name="bulan" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                @for($b = 1; $b <= 12; $b++)
                    @php
                        $mNames = [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'];
                    @endphp
                    <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>{{ $mNames[$b] }}</option>
                @endfor
            </select>

            <!-- Tahun -->
            <select name="tahun" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-700 outline-none">
                @for($t = now()->year - 2; $t <= now()->year + 1; $t++)
                    <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                @endfor
            </select>

            <!-- Status -->
            <select name="status" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 outline-none">
                <option value="">Semua Status</option>
                <option value="belum_bayar" {{ request('status') === 'belum_bayar' ? 'selected' : '' }}>Belum Bayar</option>
                <option value="menunggu_verifikasi" {{ request('status') === 'menunggu_verifikasi' ? 'selected' : '' }}>Menunggu Verifikasi</option>
                <option value="lunas" {{ request('status') === 'lunas' ? 'selected' : '' }}>Lunas</option>
                <option value="ditolak" {{ request('status') === 'ditolak' ? 'selected' : '' }}>Ditolak</option>
            </select>

            <!-- Search -->
            <div class="relative min-w-[180px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari warga/blok..."
                    class="w-full pl-8 pr-3 py-2.5 rounded-xl border border-slate-200 text-xs outline-none focus:border-blue-600">
            </div>

            <button type="submit" class="px-3.5 py-2.5 rounded-xl bg-slate-800 text-white font-bold text-xs hover:bg-slate-900 transition">
                Filter
            </button>
        </form>

        <!-- Right Buttons -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <!-- Export PDF -->
            <a href="{{ route('admin.tagihan.pdf', ['bulan' => $bulan, 'tahun' => $tahun, 'status' => request('status')]) }}" target="_blank"
                class="px-4 py-2.5 rounded-xl border border-rose-200 bg-rose-50 hover:bg-rose-100 text-rose-700 font-bold text-xs shadow-sm transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-pdf"></i>
                <span>Cetak Laporan PDF</span>
            </a>

            <!-- Tombol Generate Massal -->
            <button onclick="document.getElementById('modal-generate').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5">
                <i class="fa-solid fa-rotate"></i>
                <span>Generate Tagihan Massal</span>
            </button>
        </div>
    </div>

    <!-- Table Tagihan -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Warga / Rumah</th>
                        <th class="py-3.5 px-6">Periode</th>
                        <th class="py-3.5 px-6">Rincian Perhitungan</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Status Bayar</th>
                        <th class="py-3.5 px-6">Metode & Bukti</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($tagihans as $tagihan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                {{ $tagihan->user->name }}
                                <div class="text-xs text-slate-400 font-normal mt-0.5">{{ $tagihan->user->blok_rumah }} &bull; {{ $tagihan->user->no_hp }}</div>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700">
                                {{ $tagihan->periode }}
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-500">
                                <div>Lebar {{ $tagihan->lebar_rumah }}m &times; Rp{{ number_format($tagihan->tarif_per_meter_lebar, 0, ',', '.') }} = Rp{{ number_format($tagihan->subtotal_lebar, 0, ',', '.') }}</div>
                                <div>{{ $tagihan->jumlah_anggota_keluarga }} Orang &times; Rp{{ number_format($tagihan->tarif_per_anggota, 0, ',', '.') }} = Rp{{ number_format($tagihan->subtotal_anggota, 0, ',', '.') }}</div>
                                <div class="text-[11px] text-slate-400">+ Biaya dasar: Rp{{ number_format($tagihan->biaya_dasar, 0, ',', '.') }}</div>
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
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                        <i class="fa-solid fa-clock text-[10px]"></i> Menunggu Verifikasi
                                    </span>
                                @elseif($tagihan->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-circle-xmark text-[10px]"></i> Ditolak
                                    </span>
                                    @if($tagihan->catatan_admin)
                                        <p class="text-[11px] text-rose-500 mt-1 max-w-xs">{{ $tagihan->catatan_admin }}</p>
                                    @endif
                                @else
                                    <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fa-solid fa-hourglass-start text-[10px]"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-xs">
                                @if($tagihan->metode_bayar === 'tunai_admin')
                                    <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">Tunai Bendahara</span>
                                @elseif($tagihan->metode_bayar === 'qris')
                                    <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">Transfer QRIS</span>
                                    @if($tagihan->bukti_bayar)
                                        <a href="{{ asset('storage/' . $tagihan->bukti_bayar) }}" target="_blank" class="block text-blue-600 hover:underline mt-1 font-semibold">
                                            <i class="fa-solid fa-image mr-0.5"></i> Lihat Bukti
                                        </a>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    @if($tagihan->status === 'menunggu_verifikasi')
                                        <a href="{{ route('admin.tagihan.verifikasi') }}" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                            Verifikasi QRIS
                                        </a>
                                    @elseif($tagihan->status === 'belum_bayar' || $tagihan->status === 'ditolak')
                                        <form action="{{ route('admin.tagihan.bayar-tunai', $tagihan) }}" method="POST" onsubmit="return confirm('Tandai tagihan {{ $tagihan->user->name }} lunas secara TUNAI?')">
                                            @csrf
                                            <button type="submit" class="px-3 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition flex items-center gap-1">
                                                <i class="fa-solid fa-hand-holding-dollar"></i> Bayar Tunai
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-xs font-semibold text-emerald-600">
                                            <i class="fa-solid fa-check-double mr-1"></i> Selesai
                                        </span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="fa-regular fa-folder-open text-4xl mb-2 text-slate-300 block"></i>
                                Belum ada tagihan untuk periode {{ $bulan }}/{{ $tahun }}. Klik tombol <strong>Generate Tagihan Massal</strong> di atas untuk membuat tagihan otomatis ke seluruh warga aktif.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($tagihans->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $tagihans->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Dialog Generate Tagihan Massal -->
<div id="modal-generate" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden">
    <div class="bg-white w-full max-w-md rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 animate-in fade-in duration-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-rotate"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Generate Tagihan Otomatis</h3>
                    <p class="text-xs text-slate-500">Keluarkan tagihan ke seluruh warga aktif</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-generate').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="p-4 rounded-2xl bg-amber-50 border border-amber-200 text-amber-900 text-xs space-y-1">
            <p class="font-bold"><i class="fa-solid fa-shield-halved mr-1"></i> Keamanan Duplikasi:</p>
            <p>Sistem otomatis mengecek dan melewati warga yang sudah memiliki tagihan pada bulan & tahun yang sama.</p>
        </div>

        <form action="{{ route('admin.tagihan.generate') }}" method="POST" class="space-y-4">
            @csrf

            <div class="grid grid-cols-2 gap-4">
                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Bulan Tagihan</label>
                    <select name="bulan" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 outline-none">
                        @for($b = 1; $b <= 12; $b++)
                            <option value="{{ $b }}" {{ $bulan == $b ? 'selected' : '' }}>
                                {{ [1=>'Januari',2=>'Februari',3=>'Maret',4=>'April',5=>'Mei',6=>'Juni',7=>'Juli',8=>'Agustus',9=>'September',10=>'Oktober',11=>'November',12=>'Desember'][$b] }}
                            </option>
                        @endfor
                    </select>
                </div>

                <div>
                    <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Tahun</label>
                    <select name="tahun" required class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-bold text-slate-800 outline-none">
                        @for($t = now()->year - 1; $t <= now()->year + 1; $t++)
                            <option value="{{ $t }}" {{ $tahun == $t ? 'selected' : '' }}>{{ $t }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="pt-3 flex items-center justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-generate').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition">
                    Generate Sekarang
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
