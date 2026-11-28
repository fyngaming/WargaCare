@extends('layouts.admin')

@section('title', 'Persetujuan Pendaftaran Warga')
@section('page_title', 'Approval Pendaftaran Warga')
@section('page_subtitle', 'Verifikasi warga baru yang melakukan pendaftaran mandiri melalui aplikasi')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Permohonan Menunggu Persetujuan</h3>
                <p class="text-xs text-slate-500 mt-0.5">Warga tidak dapat login sampai Anda menekan tombol Setujui.</p>
            </div>
            <a href="{{ route('admin.warga.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                &larr; Kembali ke Data Warga
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Nama Kepala Keluarga</th>
                        <th class="py-3.5 px-6">No. WhatsApp</th>
                        <th class="py-3.5 px-6">Blok Rumah</th>
                        <th class="py-3.5 px-6">Lebar Rumah</th>
                        <th class="py-3.5 px-6">Anggota KK</th>
                        <th class="py-3.5 px-6">Waktu Daftar</th>
                        <th class="py-3.5 px-6 text-right">Keputusan</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-slate-100 font-medium">
                    @forelse($wargas as $warga)
                        <tr class="hover:bg-slate-50/80 transition">
                            <td class="py-4 px-6 font-bold text-slate-900">
                                {{ $warga->name }}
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
                            <td class="py-4 px-6 text-xs text-slate-400">
                                {{ $warga->created_at->diffForHumans() }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Tolak -->
                                    <form action="{{ route('admin.warga.reject', $warga) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin ingin menolak dan menghapus pendaftaran warga ini?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
                                            <i class="fa-solid fa-xmark mr-1"></i> Tolak
                                        </button>
                                    </form>

                                    <!-- Setujui -->
                                    <form action="{{ route('admin.warga.approve', $warga) }}" method="POST">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-bold shadow-md shadow-emerald-600/20 transition">
                                            <i class="fa-solid fa-check mr-1"></i> Setujui
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="text-center py-12 text-slate-400">
                                <i class="fa-solid fa-circle-check text-4xl mb-2 text-emerald-400 block"></i>
                                Tidak ada pendaftaran warga baru yang menunggu persetujuan.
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
@endsection
