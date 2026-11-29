@extends('layouts.admin')

@section('title', 'Kelola Tagihan Air')
@section('page_title', 'Kelola Tagihan Air')
@section('page_subtitle', 'Pencatatan meteran air bulanan, hitung otomatis pemakaian, dan status pembayaran warga')

@section('content')
<div class="space-y-6">

    <!-- Summary Cards -->
    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">
        <!-- Total Tagihan -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Tagihan Air</p>
                <h4 class="text-xl font-extrabold text-slate-900 mt-1">Rp{{ number_format($totalNominal, 0, ',', '.') }}</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Periode Terpilih</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-file-invoice-dollar"></i>
            </div>
        </div>

        <!-- Total Pemakaian Air -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Total Pemakaian Air</p>
                <h4 class="text-xl font-extrabold text-blue-600 mt-1">{{ number_format($totalPemakaianM3, 1, ',', '.') }} m³</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Tarif: Rp{{ number_format($pengaturan->tarif_per_m3 ?? 1000, 0, ',', '.') }} / m³</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-cyan-50 text-cyan-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-faucet-drip"></i>
            </div>
        </div>

        <!-- Total Lunas -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Pemasukan Lunas</p>
                <h4 class="text-xl font-extrabold text-emerald-600 mt-1">Rp{{ number_format($totalLunas, 0, ',', '.') }}</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Sudah masuk kas RT/RW</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-circle-check"></i>
            </div>
        </div>

        <!-- Belum Lunas -->
        <div class="bg-white p-5 rounded-2xl border border-slate-100 shadow-sm flex items-center justify-between">
            <div>
                <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Belum Lunas</p>
                <h4 class="text-xl font-extrabold text-amber-600 mt-1">{{ $countBelumLunas }} Warga</h4>
                <p class="text-[11px] text-slate-400 mt-0.5">Menunggu pembayaran</p>
            </div>
            <div class="w-12 h-12 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-xl">
                <i class="fa-solid fa-clock"></i>
            </div>
        </div>
    </div>

    <!-- Filter & Action Bar -->
    <div class="bg-white p-4 sm:p-5 rounded-2xl border border-slate-100 shadow-sm flex flex-col lg:flex-row items-stretch lg:items-center justify-between gap-4">
        <!-- Form Filter Periode & Pencarian -->
        <form method="GET" action="{{ route('admin.tagihan.index') }}" class="flex flex-wrap items-center gap-2.5">
            <!-- Bulan -->
            <select name="bulan" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 outline-none">
                @php
                    $namaBulanList = [
                        1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
                        5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
                        9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember'
                    ];
                @endphp
                @foreach($namaBulanList as $num => $nama)
                    <option value="{{ $num }}" {{ $bulan == $num ? 'selected' : '' }}>{{ $nama }}</option>
                @endforeach
            </select>

            <!-- Tahun -->
            <select name="tahun" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-700 outline-none">
                @for($y = now()->year + 1; $y >= 2024; $y--)
                    <option value="{{ $y }}" {{ $tahun == $y ? 'selected' : '' }}>{{ $y }}</option>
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
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama/blok..."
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
                <span>Cetak PDF</span>
            </a>

            <!-- Tombol Generate Massal -->
            <button onclick="document.getElementById('modal-generate').classList.remove('hidden')"
                class="px-4 py-2.5 rounded-xl bg-gradient-to-r from-blue-600 to-indigo-600 hover:from-blue-700 hover:to-indigo-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5">
                <i class="fa-solid fa-rotate"></i>
                <span>Generate Tagihan Bulan Ini</span>
            </button>
        </div>
    </div>

    <!-- Table Tagihan Air -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-5">Warga / Rumah</th>
                        <th class="py-3.5 px-4 text-center">Meter Bulan Lalu</th>
                        <th class="py-3.5 px-4 text-center">Meter Bulan Ini</th>
                        <th class="py-3.5 px-4 text-center">Pemakaian (m³)</th>
                        <th class="py-3.5 px-4 text-right">Tarif / m³</th>
                        <th class="py-3.5 px-5 text-right">Total Tagihan</th>
                        <th class="py-3.5 px-4 text-center">Status</th>
                        <th class="py-3.5 px-4">Metode & Bukti</th>
                        <th class="py-3.5 px-5 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($tagihans as $tagihan)
                        <tr class="hover:bg-slate-50/80 transition">
                            <!-- Warga -->
                            <td class="py-4 px-5">
                                <div class="font-bold text-slate-900">{{ $tagihan->user->name }}</div>
                                <div class="text-xs text-slate-400 mt-0.5">
                                    <span class="inline-flex items-center gap-1 font-semibold text-slate-600">
                                        <i class="fa-solid fa-house-chimney text-[10px] text-blue-500"></i> {{ $tagihan->user->blok_rumah ?? '-' }}
                                    </span>
                                    &bull; {{ $tagihan->user->no_hp }}
                                </div>
                            </td>

                            <!-- Meter Bulan Lalu (Awal) -->
                            <td class="py-4 px-4 text-center font-semibold text-slate-500">
                                <span class="bg-slate-100 text-slate-700 px-2.5 py-1 rounded-lg text-xs font-mono font-bold">
                                    {{ number_format($tagihan->meter_awal, 1, ',', '.') }} m³
                                </span>
                            </td>

                            <!-- Meter Bulan Ini (Akhir) -->
                            <td class="py-4 px-4 text-center font-bold text-slate-800">
                                <span class="bg-blue-50 text-blue-700 px-2.5 py-1 rounded-lg text-xs font-mono font-bold border border-blue-200/60">
                                    {{ number_format($tagihan->meter_akhir, 1, ',', '.') }} m³
                                </span>
                            </td>

                            <!-- Pemakaian (m3) -->
                            <td class="py-4 px-4 text-center font-extrabold text-blue-600 text-sm">
                                {{ number_format($tagihan->jumlah_pemakaian, 1, ',', '.') }} m³
                            </td>

                            <!-- Tarif / m3 -->
                            <td class="py-4 px-4 text-right text-xs font-semibold text-slate-600">
                                Rp{{ number_format($tagihan->tarif_per_m3, 0, ',', '.') }}
                            </td>

                            <!-- Total Tagihan -->
                            <td class="py-4 px-5 text-right font-extrabold text-slate-900 text-base">
                                Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                            </td>

                            <!-- Status -->
                            <td class="py-4 px-4 text-center">
                                @if($tagihan->status === 'lunas')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <i class="fa-solid fa-circle-check text-[10px]"></i> Lunas
                                    </span>
                                @elseif($tagihan->status === 'menunggu_verifikasi')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-amber-50 text-amber-700 border border-amber-200 animate-pulse">
                                        <i class="fa-solid fa-clock text-[10px]"></i> Verifikasi
                                    </span>
                                @elseif($tagihan->status === 'ditolak')
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-rose-50 text-rose-700 border border-rose-200">
                                        <i class="fa-solid fa-circle-xmark text-[10px]"></i> Ditolak
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <i class="fa-solid fa-hourglass-start text-[10px]"></i> Belum Bayar
                                    </span>
                                @endif
                            </td>

                            <!-- Metode & Bukti -->
                            <td class="py-4 px-4 text-xs">
                                @if($tagihan->metode_bayar === 'tunai_admin')
                                    <span class="font-bold text-blue-700 bg-blue-50 px-2 py-0.5 rounded">Tunai Bendahara</span>
                                @elseif($tagihan->metode_bayar === 'qris')
                                    <span class="font-bold text-emerald-700 bg-emerald-50 px-2 py-0.5 rounded">QRIS</span>
                                    @if($tagihan->bukti_bayar)
                                        <a href="{{ asset('storage/' . $tagihan->bukti_bayar) }}" target="_blank" class="block text-blue-600 hover:underline mt-0.5 font-semibold">
                                            <i class="fa-solid fa-image mr-0.5"></i> Bukti
                                        </a>
                                    @endif
                                @else
                                    <span class="text-slate-400">-</span>
                                @endif
                            </td>

                            <!-- Aksi -->
                            <td class="py-4 px-5 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Tombol Catat / Ubah Meter -->
                                    <button type="button" 
                                        onclick="openModalMeteran({{ $tagihan->id }}, '{{ addslashes($tagihan->user->name) }}', '{{ addslashes($tagihan->user->blok_rumah ?? '-') }}', {{ $tagihan->meter_awal }}, {{ $tagihan->meter_akhir }}, {{ $tagihan->tarif_per_m3 }})"
                                        class="px-2.5 py-1.5 rounded-lg border border-slate-200 bg-white hover:bg-slate-50 text-slate-700 font-bold text-xs transition flex items-center gap-1 shadow-sm"
                                        title="Catat Angka Meteran Air">
                                        <i class="fa-solid fa-gauge text-blue-600"></i> Catat Meter
                                    </button>

                                    @if($tagihan->status === 'menunggu_verifikasi')
                                        <a href="{{ route('admin.tagihan.verifikasi') }}" class="px-2.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs transition">
                                            Verifikasi
                                        </a>
                                    @elseif($tagihan->status === 'belum_bayar' || $tagihan->status === 'ditolak')
                                        <form action="{{ route('admin.tagihan.bayar-tunai', $tagihan) }}" method="POST" onsubmit="return confirm('Tandai tagihan {{ $tagihan->user->name }} LUNAS secara TUNAI?')">
                                            @csrf
                                            <button type="submit" class="px-2.5 py-1.5 rounded-lg border border-blue-200 bg-blue-50 hover:bg-blue-100 text-blue-700 font-bold text-xs transition" title="Lunasi Tunai">
                                                <i class="fa-solid fa-hand-holding-dollar"></i> Tunai
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="9" class="py-12 text-center text-slate-400">
                                <div class="w-16 h-16 rounded-2xl bg-slate-100 text-slate-400 flex items-center justify-center text-2xl mx-auto mb-3">
                                    <i class="fa-solid fa-faucet-drip"></i>
                                </div>
                                <p class="text-sm font-bold text-slate-700">Belum ada tagihan air untuk periode ini.</p>
                                <p class="text-xs text-slate-400 mt-1">Klik tombol <b>"Generate Tagihan Bulan Ini"</b> di atas untuk membuat tagihan otomatis seluruh warga.</p>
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

<!-- Modal Catat / Ubah Meteran Air -->
<div id="modal-meteran" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 transform transition-all">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <div class="flex items-center gap-2.5">
                <div class="w-9 h-9 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-base">
                    <i class="fa-solid fa-gauge-high"></i>
                </div>
                <div>
                    <h3 class="font-extrabold text-slate-900 text-sm">Catat Meteran Air</h3>
                    <p id="modal-warga-info" class="text-xs text-slate-500 font-medium"></p>
                </div>
            </div>
            <button onclick="closeModalMeteran()" class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form id="form-meteran" method="POST" action="" class="space-y-4 pt-4">
            @csrf
            @method('PUT')

            <!-- Meter Bulan Lalu (Awal) -->
            <div>
                <label for="input_meter_awal" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Meteran Bulan Lalu (m³)
                </label>
                <div class="relative">
                    <input type="number" step="0.1" min="0" id="input_meter_awal" name="meter_awal" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-slate-50 text-slate-800 font-bold text-sm outline-none focus:border-blue-600 focus:bg-white transition"
                        oninput="kalkulasiLive()">
                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-slate-400">m³</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Angka meteran penutupan bulan sebelumnya.</p>
            </div>

            <!-- Meter Bulan Ini (Akhir) -->
            <div>
                <label for="input_meter_akhir" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1">
                    Meteran Bulan Ini / Terakhir (m³)
                </label>
                <div class="relative">
                    <input type="number" step="0.1" min="0" id="input_meter_akhir" name="meter_akhir" required
                        class="w-full px-4 py-2.5 rounded-xl border border-blue-300 bg-blue-50/30 text-blue-900 font-extrabold text-base outline-none focus:border-blue-600 focus:bg-white transition"
                        oninput="kalkulasiLive()">
                    <span class="absolute inset-y-0 right-0 pr-4 flex items-center text-xs font-bold text-blue-500">m³</span>
                </div>
                <p class="text-[11px] text-slate-400 mt-1">Angka yang tertera di fisik meteran air saat ini.</p>
            </div>

            <!-- Live Calculation Preview Card -->
            <div class="p-4 rounded-2xl bg-gradient-to-br from-slate-900 to-slate-800 text-white space-y-2">
                <div class="flex justify-between items-center text-xs text-slate-300">
                    <span>Pemakaian Air:</span>
                    <span id="preview-pemakaian" class="font-bold text-cyan-300 text-sm">0 m³</span>
                </div>
                <div class="flex justify-between items-center text-xs text-slate-300">
                    <span>Tarif per m³:</span>
                    <span id="preview-tarif" class="font-semibold text-slate-300">Rp1.000 / m³</span>
                </div>
                <div class="border-t border-slate-700 pt-2 flex justify-between items-center">
                    <span class="text-xs font-bold text-white">Total Tagihan:</span>
                    <span id="preview-total" class="text-lg font-black text-emerald-400">Rp0</span>
                </div>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="closeModalMeteran()" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition flex items-center gap-1.5">
                    <i class="fa-solid fa-floppy-disk"></i> Simpan Meteran
                </button>
            </div>
        </form>
    </div>
</div>

<!-- Modal Generate Tagihan Massal -->
<div id="modal-generate" class="fixed inset-0 z-50 bg-slate-900/60 backdrop-blur-sm hidden flex items-center justify-center p-4">
    <div class="bg-white rounded-3xl max-w-md w-full p-6 shadow-2xl border border-slate-100 transform transition-all">
        <div class="flex items-center justify-between pb-4 border-b border-slate-100">
            <h3 class="font-extrabold text-slate-900 text-sm">Generate Tagihan Air Massal</h3>
            <button onclick="document.getElementById('modal-generate').classList.add('hidden')" class="w-8 h-8 rounded-full bg-slate-100 text-slate-400 hover:text-slate-600 flex items-center justify-center text-xs">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <form action="{{ route('admin.tagihan.generate') }}" method="POST" class="space-y-4 pt-4">
            @csrf

            <p class="text-xs text-slate-500 leading-relaxed">
                Sistem akan membuatkan baris tagihan baru untuk <b>seluruh warga aktif</b>. Meteran bulan lalu (awal) akan otomatis diambil dari meteran akhir tagihan sebelumnya.
            </p>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Bulan</label>
                    <select name="bulan" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-600">
                        @foreach($namaBulanList as $num => $nama)
                            <option value="{{ $num }}" {{ now()->month == $num ? 'selected' : '' }}>{{ $nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-700 mb-1">Tahun</label>
                    <select name="tahun" class="w-full px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold outline-none focus:border-blue-600">
                        @for($y = now()->year + 1; $y >= 2024; $y--)
                            <option value="{{ $y }}" {{ now()->year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
            </div>

            <div class="p-3.5 bg-blue-50 rounded-xl border border-blue-100 text-[11px] text-blue-700 space-y-1">
                <p class="font-bold flex items-center gap-1">
                    <i class="fa-solid fa-circle-info"></i> Tarif Aktif Saat Ini:
                </p>
                <p>Rp{{ number_format($pengaturan->tarif_per_m3 ?? 1000, 0, ',', '.') }} per meter kubik (m³)</p>
            </div>

            <div class="pt-2 flex justify-end gap-2">
                <button type="button" onclick="document.getElementById('modal-generate').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-bold text-xs hover:bg-slate-50 transition">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition">
                    Proses Generate
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    let activeTarifM3 = 1000;

    function openModalMeteran(tagihanId, wargaName, blokRumah, meterAwal, meterAkhir, tarifM3) {
        activeTarifM3 = tarifM3 || 1000;
        document.getElementById('modal-warga-info').innerText = wargaName + ' (' + blokRumah + ')';
        document.getElementById('form-meteran').action = '/admin/tagihan/' + tagihanId + '/meteran';
        document.getElementById('input_meter_awal').value = meterAwal;
        document.getElementById('input_meter_akhir').value = meterAkhir;
        document.getElementById('preview-tarif').innerText = 'Rp' + Number(activeTarifM3).toLocaleString('id-ID') + ' / m³';
        
        kalkulasiLive();
        document.getElementById('modal-meteran').classList.remove('hidden');
    }

    function closeModalMeteran() {
        document.getElementById('modal-meteran').classList.add('hidden');
    }

    function kalkulasiLive() {
        const awal = parseFloat(document.getElementById('input_meter_awal').value) || 0;
        const akhir = parseFloat(document.getElementById('input_meter_akhir').value) || 0;
        const pemakaian = Math.max(0, akhir - awal);
        const total = pemakaian * activeTarifM3;

        document.getElementById('preview-pemakaian').innerText = pemakaian.toFixed(1) + ' m³';
        document.getElementById('preview-total').innerText = 'Rp' + Math.round(total).toLocaleString('id-ID');
    }
</script>
@endsection
