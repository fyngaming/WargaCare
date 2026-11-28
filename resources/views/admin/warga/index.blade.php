@extends('layouts.admin')

@section('title', 'Data Warga RT/RW')
@section('page_title', 'Kelola Data Warga')
@section('page_subtitle', 'Manajemen Kepala Keluarga, nomor WhatsApp login, dan data fisik rumah')

@section('content')
<div class="space-y-6">

    <!-- Action Toolbar & Buttons -->
    <div class="bg-white p-5 rounded-3xl border border-slate-100 shadow-sm flex flex-col md:flex-row md:items-center md:justify-between gap-4">
        <!-- Search & Filter -->
        <form action="{{ route('admin.warga.index') }}" method="GET" class="flex flex-wrap items-center gap-2.5 flex-1">
            <div class="relative flex-1 min-w-[200px]">
                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 text-xs"></i>
                <input type="text" name="search" value="{{ request('search') }}" placeholder="Cari nama warga, blok, atau no HP..."
                    class="w-full pl-9 pr-4 py-2.5 rounded-xl border border-slate-200 text-xs font-medium focus:border-blue-600 focus:ring-4 focus:ring-blue-100 outline-none transition">
            </div>

            <select name="status" onchange="this.form.submit()" class="px-3 py-2.5 rounded-xl border border-slate-200 text-xs font-semibold text-slate-600 outline-none">
                <option value="">Semua Status</option>
                <option value="aktif" {{ request('status') === 'aktif' ? 'selected' : '' }}>Aktif</option>
                <option value="nonaktif" {{ request('status') === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
            </select>

            <button type="submit" class="px-4 py-2.5 rounded-xl bg-slate-800 hover:bg-slate-900 text-white font-bold text-xs transition">
                Filter
            </button>
            @if(request('search') || request('status'))
                <a href="{{ route('admin.warga.index') }}" class="px-3 py-2.5 rounded-xl bg-slate-100 text-slate-600 hover:bg-slate-200 font-semibold text-xs transition">
                    Reset
                </a>
            @endif
        </form>

        <!-- Right Buttons -->
        <div class="flex flex-wrap items-center gap-2.5 shrink-0">
            <!-- Link Tab Approval -->
            <a href="{{ route('admin.warga.pending') }}" class="px-3.5 py-2.5 rounded-xl border border-amber-300 bg-amber-50 text-amber-800 font-bold text-xs hover:bg-amber-100 transition flex items-center gap-1.5">
                <i class="fa-solid fa-user-clock text-amber-600"></i>
                <span>Approval Pending</span>
                @if($totalPending > 0)
                    <span class="px-1.5 py-0.5 rounded-full text-[10px] bg-amber-500 text-white font-extrabold">{{ $totalPending }}</span>
                @endif
            </a>

            <!-- Download Template Excel -->
            <a href="{{ route('admin.warga.template') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-semibold text-xs transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-excel text-emerald-600"></i>
                <span>Template Excel</span>
            </a>

            <!-- Tombol Modal Import -->
            <button onclick="document.getElementById('modal-import').classList.remove('hidden')" class="px-3.5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition flex items-center gap-1.5">
                <i class="fa-solid fa-file-import"></i>
                <span>Import Excel</span>
            </button>

            <!-- Tombol Tambah Manual -->
            <a href="{{ route('admin.warga.create') }}" class="px-4 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/20 transition flex items-center gap-1.5">
                <i class="fa-solid fa-plus"></i>
                <span>Tambah Warga</span>
            </a>
        </div>
    </div>

    <!-- Table Warga -->
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Nama Kepala Keluarga</th>
                        <th class="py-3.5 px-6">No. WhatsApp</th>
                        <th class="py-3.5 px-6">Blok Rumah</th>
                        <th class="py-3.5 px-6">Lebar Rumah</th>
                        <th class="py-3.5 px-6">Anggota KK</th>
                        <th class="py-3.5 px-6">Status Akun</th>
                        <th class="py-3.5 px-6 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($wargas as $warga)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                {{ $warga->name }}
                                @if($warga->must_change_password)
                                    <span class="ml-1 text-[10px] font-bold px-1.5 py-0.5 rounded bg-blue-50 text-blue-600 border border-blue-200">Wajib Ganti Sandi</span>
                                @endif
                            </td>
                            <td class="py-4 px-6">
                                <a href="https://wa.me/{{ preg_replace('/^0/', '62', $warga->no_hp) }}" target="_blank" class="text-blue-600 hover:underline flex items-center gap-1.5">
                                    <i class="fa-brands fa-whatsapp text-emerald-500 text-base"></i>
                                    <span>{{ $warga->no_hp }}</span>
                                </a>
                            </td>
                            <td class="py-4 px-6">
                                <span class="px-2.5 py-1 rounded-lg bg-slate-100 text-slate-700 text-xs font-bold">
                                    {{ $warga->blok_rumah }}
                                </span>
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700">
                                {{ $warga->lebar_rumah }} Meter
                            </td>
                            <td class="py-4 px-6 font-semibold text-slate-700">
                                {{ $warga->jumlah_anggota_keluarga }} Orang
                            </td>
                            <td class="py-4 px-6">
                                @if($warga->isAktif())
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-emerald-50 text-emerald-700 border border-emerald-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Aktif
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-2.5 py-1 rounded-full text-xs font-bold bg-slate-100 text-slate-600 border border-slate-200">
                                        <span class="w-1.5 h-1.5 rounded-full bg-slate-400"></span> Nonaktif
                                    </span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-1.5">
                                    <!-- Edit -->
                                    <a href="{{ route('admin.warga.edit', $warga) }}" title="Edit Data Warga" class="w-8 h-8 rounded-lg border border-slate-200 hover:bg-slate-100 flex items-center justify-center text-slate-600 transition">
                                        <i class="fa-solid fa-pen text-xs"></i>
                                    </a>

                                    <!-- Toggle Status Aktif/Nonaktif -->
                                    <form action="{{ route('admin.warga.toggle-status', $warga) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit" title="{{ $warga->isAktif() ? 'Nonaktifkan Akun' : 'Aktifkan Akun' }}" class="w-8 h-8 rounded-lg border {{ $warga->isAktif() ? 'border-amber-200 text-amber-600 hover:bg-amber-50' : 'border-emerald-200 text-emerald-600 hover:bg-emerald-50' }} flex items-center justify-center transition">
                                            <i class="fa-solid {{ $warga->isAktif() ? 'fa-ban' : 'fa-check' }} text-xs"></i>
                                        </button>
                                    </form>

                                    <!-- Hapus Permanen (Remove) -->
                                    <form action="{{ route('admin.warga.destroy', $warga) }}" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin MENGHAPUS data warga {{ $warga->name }} ({{ $warga->blok_rumah }}) secara permanen dari sistem?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" title="Hapus Data Warga" class="w-8 h-8 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-600 hover:text-white flex items-center justify-center transition">
                                            <i class="fa-solid fa-trash-can text-xs"></i>
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="fa-solid fa-user-slash text-4xl mb-2 text-slate-300 block"></i>
                                Tidak ada data warga yang sesuai kriteria pencarian.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if($wargas->hasPages())
            <div class="p-4 border-t border-slate-100">
                {{ $wargas->links() }}
            </div>
        @endif
    </div>

</div>

<!-- Modal Dialog Import Excel -->
<div id="modal-import" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden">
    <div class="bg-white w-full max-w-lg rounded-3xl p-6 sm:p-8 shadow-2xl space-y-5 animate-in fade-in duration-200">
        <div class="flex items-center justify-between border-b border-slate-100 pb-4">
            <div class="flex items-center gap-3">
                <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-lg">
                    <i class="fa-solid fa-file-excel"></i>
                </div>
                <div>
                    <h3 class="font-bold text-slate-900 text-base">Import Data Warga Excel</h3>
                    <p class="text-xs text-slate-500">Unggah berkas spreadsheet .xlsx / .csv</p>
                </div>
            </div>
            <button onclick="document.getElementById('modal-import').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <div class="p-4 rounded-2xl bg-blue-50 border border-blue-200 text-blue-900 text-xs space-y-1">
            <p class="font-bold"><i class="fa-solid fa-circle-info mr-1"></i> Informasi Password Otomatis:</p>
            <p>Password default warga otomatis diset ke <strong>6 digit terakhir nomor WhatsApp</strong>, dan akun otomatis ditandai wajib mengganti password saat login pertama kali.</p>
        </div>

        <form action="{{ route('admin.warga.import') }}" method="POST" enctype="multipart/form-data" class="space-y-4">
            @csrf
            <div>
                <label class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-2">Pilih Berkas Excel</label>
                <input type="file" name="file" accept=".xlsx,.xls,.csv" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 text-xs font-medium focus:border-blue-600 outline-none">
            </div>

            <div class="flex items-center justify-between pt-2">
                <a href="{{ route('admin.warga.template') }}" class="text-xs text-blue-600 font-bold hover:underline">
                    <i class="fa-solid fa-download mr-1"></i> Unduh Format Template
                </a>
                <div class="flex items-center gap-2">
                    <button type="button" onclick="document.getElementById('modal-import').classList.add('hidden')" class="px-4 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
                        Batal
                    </button>
                    <button type="submit" class="px-5 py-2.5 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition">
                        Unggah & Import
                    </button>
                </div>
            </div>
        </form>
    </div>
</div>
@endsection
