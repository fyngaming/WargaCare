@extends('layouts.admin')

@section('title', 'Edit Data Warga')
@section('page_title', 'Edit Warga')
@section('page_subtitle', 'Perbarui data identitas rumah dan nomor kontak warga')

@section('content')
<div class="max-w-2xl mx-auto">
    <div class="bg-white rounded-3xl border border-slate-100 shadow-sm p-6 sm:p-8">
        <form action="{{ route('admin.warga.update', $user) }}" method="POST" class="space-y-5">
            @csrf
            @method('PUT')

            <!-- Nama Kepala Keluarga -->
            <div>
                <label for="name" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nama Kepala Keluarga (KK)</label>
                <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm font-semibold outline-none transition">
                @error('name')
                    <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                @enderror
            </div>

            <!-- Grid No WA & Blok Rumah -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="no_hp" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Nomor WhatsApp</label>
                    <input type="text" id="no_hp" name="no_hp" value="{{ old('no_hp', $user->no_hp) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm font-semibold outline-none transition">
                    @error('no_hp')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="blok_rumah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Blok / Nomor Rumah</label>
                    <input type="text" id="blok_rumah" name="blok_rumah" value="{{ old('blok_rumah', $user->blok_rumah) }}" required
                        class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm font-semibold outline-none transition">
                    @error('blok_rumah')
                        <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                    @enderror
                </div>
            </div>

            <!-- Grid Parameter Hitungan Retribusi -->
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4 bg-slate-50 p-4 rounded-2xl border border-slate-200">
                <div>
                    <label for="lebar_rumah" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Lebar Depan Rumah (Meter)</label>
                    <input type="number" step="0.5" min="0" max="100" id="lebar_rumah" name="lebar_rumah" value="{{ old('lebar_rumah', $user->lebar_rumah) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-blue-600 text-sm font-bold outline-none transition">
                </div>

                <div>
                    <label for="jumlah_anggota_keluarga" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Jumlah Anggota Keluarga</label>
                    <input type="number" min="1" max="30" id="jumlah_anggota_keluarga" name="jumlah_anggota_keluarga" value="{{ old('jumlah_anggota_keluarga', $user->jumlah_anggota_keluarga) }}" required
                        class="w-full px-4 py-2.5 rounded-xl border border-slate-200 bg-white focus:border-blue-600 text-sm font-bold outline-none transition">
                </div>
            </div>

            <!-- Status Akun -->
            <div>
                <label for="status_akun" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Status Akun</label>
                <select id="status_akun" name="status_akun" class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm font-semibold outline-none transition">
                    <option value="aktif" {{ old('status_akun', $user->status_akun) === 'aktif' ? 'selected' : '' }}>Aktif</option>
                    <option value="nonaktif" {{ old('status_akun', $user->status_akun) === 'nonaktif' ? 'selected' : '' }}>Nonaktif</option>
                </select>
            </div>

            <!-- Reset Password -->
            <div>
                <label for="password" class="block text-xs font-bold text-slate-700 uppercase tracking-wider mb-1.5">Ganti Password (Kosongkan jika tidak diubah)</label>
                <input type="password" id="password" name="password" placeholder="Isi password baru jika ingin mereset..."
                    class="w-full px-4 py-3 rounded-xl border border-slate-200 focus:border-blue-600 text-sm outline-none transition">
            </div>

            <div class="pt-4 border-t border-slate-100 flex items-center justify-end gap-3">
                <a href="{{ route('admin.warga.index') }}" class="px-5 py-2.5 rounded-xl border border-slate-200 text-slate-600 font-semibold text-xs hover:bg-slate-50 transition">
                    Batal
                </a>
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>
</div>
@endsection
