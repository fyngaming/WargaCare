@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran QRIS')
@section('page_title', 'Verifikasi Pembayaran QRIS')
@section('page_subtitle', 'Tinjau bukti transfer yang diunggah warga untuk disetujui (Lunas) atau ditolak')

@section('content')
<div class="space-y-6">

    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm overflow-hidden">
        <div class="p-6 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 class="font-extrabold text-slate-900 text-base">Daftar Bukti Transfer Menunggu Konfirmasi</h3>
                <p class="text-xs text-slate-500 mt-0.5">Pastikan nominal transfer sesuai dengan total tagihan sebelum menyetujui.</p>
            </div>
            <a href="{{ route('admin.tagihan.index') }}" class="text-xs font-bold text-blue-600 hover:underline">
                &larr; Kembali ke Kelola Tagihan
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left text-sm text-slate-600">
                <thead class="bg-slate-50 text-slate-400 uppercase text-[11px] font-bold tracking-wider border-b border-slate-100">
                    <tr>
                        <th class="py-3.5 px-6">Warga / Rumah</th>
                        <th class="py-3.5 px-6">Periode</th>
                        <th class="py-3.5 px-6">Total Tagihan</th>
                        <th class="py-3.5 px-6">Bukti Transfer</th>
                        <th class="py-3.5 px-6">Waktu Unggah</th>
                        <th class="py-3.5 px-6 text-right">Keputusan</th>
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
                            <td class="py-4 px-6 font-extrabold text-slate-900">
                                Rp{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}
                            </td>
                            <td class="py-4 px-6">
                                @if($tagihan->bukti_bayar)
                                    <button type="button" onclick="openPreview('{{ asset('storage/' . $tagihan->bukti_bayar) }}', '{{ $tagihan->user->name }}', '{{ $tagihan->periode }}', '{{ number_format($tagihan->total_tagihan, 0, ',', '.') }}')" class="group flex items-center gap-2 p-1.5 rounded-xl border border-slate-200 hover:border-blue-400 bg-slate-50 transition">
                                        <img src="{{ asset('storage/' . $tagihan->bukti_bayar) }}" alt="Bukti" class="w-10 h-10 object-cover rounded-lg">
                                        <span class="text-xs font-bold text-blue-600 group-hover:underline pr-2">
                                            <i class="fa-solid fa-magnifying-glass-plus mr-1"></i> Perbesar Bukti
                                        </span>
                                    </button>
                                @else
                                    <span class="text-xs text-slate-400">Tidak ada gambar</span>
                                @endif
                            </td>
                            <td class="py-4 px-6 text-xs text-slate-400">
                                {{ $tagihan->updated_at->diffForHumans() }}
                            </td>
                            <td class="py-4 px-6 text-right">
                                <div class="flex items-center justify-end gap-2">
                                    <!-- Tombol Buka Modal Tolak -->
                                    <button type="button" onclick="openModalTolak('{{ route('admin.tagihan.tolak', $tagihan) }}', '{{ $tagihan->user->name }}', '{{ $tagihan->periode }}')" class="px-3 py-1.5 rounded-lg border border-rose-200 text-rose-600 hover:bg-rose-50 text-xs font-bold transition">
                                        <i class="fa-solid fa-xmark mr-1"></i> Tolak
                                    </button>

                                    <!-- Tombol Setujui -->
                                    <form action="{{ route('admin.tagihan.setujui', $tagihan) }}" method="POST" onsubmit="return confirm('Apakah Anda yakin menyetujui pembayaran ini sebagai LUNAS?')">
                                        @csrf
                                        <button type="submit" class="px-3.5 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs shadow-md shadow-emerald-600/20 transition">
                                            <i class="fa-solid fa-check mr-1"></i> Setujui (Lunas)
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center py-12 text-slate-400">
                                <i class="fa-solid fa-circle-check text-4xl mb-2 text-emerald-400 block"></i>
                                Semua pembayaran telah diverifikasi! Tidak ada tagihan yang menunggu konfirmasi saat ini.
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

<!-- Modal Preview Bukti Transfer Zoom -->
<div id="modal-preview" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/80 backdrop-blur-md hidden">
    <div class="bg-white w-full max-w-lg rounded-3xl overflow-hidden shadow-2xl space-y-4 animate-in fade-in duration-200">
        <div class="p-5 border-b border-slate-100 flex items-center justify-between">
            <div>
                <h3 id="preview-title" class="font-bold text-slate-900 text-base">Foto Bukti Transfer</h3>
                <p id="preview-subtitle" class="text-xs text-slate-500"></p>
            </div>
            <button onclick="document.getElementById('modal-preview').classList.add('hidden')" class="w-8 h-8 rounded-lg bg-slate-100 hover:bg-slate-200 text-slate-600 flex items-center justify-center">
                <i class="fa-solid fa-xmark"></i>
            </button>
        </div>

        <div class="p-4 max-h-[70vh] overflow-y-auto flex items-center justify-center bg-slate-900/5">
            <img id="preview-img" src="" alt="Bukti Transfer" class="max-h-[60vh] max-w-full rounded-xl shadow-md object-contain">
        </div>

        <div class="p-4 border-t border-slate-100 text-right">
            <button onclick="document.getElementById('modal-preview').classList.add('hidden')" class="px-5 py-2 rounded-xl bg-slate-800 text-white text-xs font-bold">
                Tutup
            </button>
        </div>
    </div>
</div>

<!-- Modal Form Tolak Tagihan -->
<div id="modal-tolak" class="fixed inset-0 z-50 flex items-center justify-center p-4 bg-slate-950/60 backdrop-blur-sm hidden">
    <div class="bg-white w-full max-w-md rounded-3xl p-6 sm:p-8 shadow-2xl space-y-4">
        <div class="flex items-center justify-between border-b border-slate-100 pb-3">
            <h3 class="font-bold text-slate-900 text-base">Tolak Pembayaran QRIS</h3>
            <button onclick="document.getElementById('modal-tolak').classList.add('hidden')" class="text-slate-400 hover:text-slate-600">
                <i class="fa-solid fa-xmark text-lg"></i>
            </button>
        </div>

        <form id="form-tolak" action="" method="POST" class="space-y-4">
            @csrf
            <div>
                <p id="tolak-warga" class="text-xs font-bold text-slate-800 mb-2"></p>
                <label for="catatan_admin" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Alasan Penolakan (Akan Dibaca Warga)</label>
                <textarea id="catatan_admin" name="catatan_admin" rows="3" required
                    placeholder="Contoh: Nominal transfer kurang Rp5.000 / Foto bukti buram atau tidak terbaca..."
                    class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-rose-500 text-xs outline-none transition"></textarea>
            </div>

            <div class="flex justify-end gap-2 pt-2">
                <button type="button" onclick="document.getElementById('modal-tolak').classList.add('hidden')" class="px-4 py-2 rounded-xl border border-slate-200 text-slate-600 text-xs font-bold">
                    Batal
                </button>
                <button type="submit" class="px-5 py-2 rounded-xl bg-rose-600 hover:bg-rose-700 text-white text-xs font-bold shadow-md shadow-rose-600/20">
                    Kirim Penolakan
                </button>
            </div>
        </form>
    </div>
</div>

@push('scripts')
<script>
    function openPreview(imgUrl, nama, periode, nominal) {
        document.getElementById('preview-img').src = imgUrl;
        document.getElementById('preview-title').innerText = 'Bukti Pembayaran: ' + nama;
        document.getElementById('preview-subtitle').innerText = 'Periode ' + periode + ' • Total Rp' + nominal;
        document.getElementById('modal-preview').classList.remove('hidden');
    }

    function openModalTolak(actionUrl, nama, periode) {
        document.getElementById('form-tolak').action = actionUrl;
        document.getElementById('tolak-warga').innerText = 'Warga: ' + nama + ' (Periode ' + periode + ')';
        document.getElementById('modal-tolak').classList.remove('hidden');
    }
</script>
@endpush
@endsection
