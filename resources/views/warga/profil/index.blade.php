@extends('layouts.warga')

@section('title', 'Profil Rumah & Akun Warga')

@section('content')
<div class="max-w-xl mx-auto space-y-6">

    <div class="bg-white rounded-3xl border border-slate-200/80 shadow-sm p-6 sm:p-8 space-y-6">
        <div>
            <h3 class="font-extrabold text-slate-900 text-lg">Data Rumah & Akun Warga</h3>
            <p class="text-xs text-slate-500 mt-1">Data Kepala Keluarga yang terdaftar di sistem pengurus RT/RW</p>
        </div>

        <!-- Readonly Data Rumah RT/RW -->
        <div class="bg-slate-50 p-5 rounded-2xl border border-slate-200/80 space-y-3">
            <p class="text-xs font-bold text-slate-400 uppercase tracking-wider">Identitas Rumah RT/RW</p>
            <div class="grid grid-cols-2 gap-3 text-xs">
                <div>
                    <span class="text-slate-400 block text-[11px]">Blok / Nomor Rumah:</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $user->blok_rumah }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Nomor WhatsApp:</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $user->no_hp }}</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Lebar Depan Rumah:</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $user->lebar_rumah }} Meter</span>
                </div>
                <div>
                    <span class="text-slate-400 block text-[11px]">Anggota Keluarga:</span>
                    <span class="font-bold text-slate-800 text-sm">{{ $user->jumlah_anggota_keluarga }} Jiwa</span>
                </div>
            </div>
            <p class="text-[11px] text-slate-400 pt-1">
                *Jika ada perubahan blok rumah, lebar depan, atau jumlah anggota, silakan melapor ke Pengurus RT/RW.
            </p>
        </div>

        <!-- Form Edit Nama & Password Mandiri -->
        <form action="{{ route('warga.profil.update') }}" method="POST" class="space-y-4 pt-2">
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

            <!-- Ganti Password Baru Opsional -->
            <div class="pt-3 border-t border-slate-100 space-y-3">
                <p class="text-xs font-bold text-slate-800">Ubah Password Akun (Opsional)</p>
                <p class="text-[11px] text-slate-400">Kosongkan jika tidak ingin mengganti password Anda.</p>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
                    <div>
                        <label for="password" class="block text-[11px] font-bold text-slate-600 mb-1">Password Baru</label>
                        <input type="password" id="password" name="password" placeholder="Minimal 6 karakter"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-600 text-xs outline-none">
                        @error('password')
                            <p class="text-xs text-rose-500 mt-1">{{ $message }}</p>
                        @enderror
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-[11px] font-bold text-slate-600 mb-1">Ulangi Password Baru</label>
                        <input type="password" id="password_confirmation" name="password_confirmation" placeholder="Konfirmasi password"
                            class="w-full px-3.5 py-2.5 rounded-xl border border-slate-200 focus:border-blue-600 text-xs outline-none">
                    </div>
                </div>
            </div>

            <div class="pt-4 flex justify-end">
                <button type="submit" class="px-6 py-2.5 rounded-xl bg-blue-600 hover:bg-blue-700 text-white font-bold text-xs shadow-md shadow-blue-600/30 transition">
                    Simpan Perubahan
                </button>
            </div>
        </form>
    </div>

</div>
@endsection
